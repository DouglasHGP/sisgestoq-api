<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Entrega;
use App\Models\EntregaItem;
use App\Models\Estoque;
use App\Models\LogAuditoria;
use App\Models\MovimentacaoEstoque;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EntregaProcessamentoController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'beneficiario_id' => 'nullable|exists:beneficiarios,id',
            'observacoes' => 'nullable|string',
            'itens' => 'required|array|min:1',

            'itens.*.estoque_id' => 'required|exists:estoques,id',
            'itens.*.quantidade' => 'required|numeric|min:0.01',
        ]);

        $user = auth()->user();

        $entrega = DB::transaction(function () use ($request, $user) {

            $ehBaixaInterna = is_null($request->beneficiario_id);

            // =========================================
            // CRIA A ENTREGA / BAIXA
            // =========================================

            $entrega = Entrega::create([
                'organizacao_id' => $user->organizacao_id,
                'beneficiario_id' => $request->beneficiario_id,
                'user_id' => $user->id,
                'data_entrega' => now(),
                'status' => 'concluida',
                'has_comprovacao' => false,
                'observacoes' => $request->observacoes,
            ]);

            // =========================================
            // PROCESSA CADA ITEM
            // =========================================

            foreach ($request->itens as $itemInput) {

                $estoque = Estoque::findOrFail($itemInput['estoque_id']);

                // =====================================
                // VALIDAÇÃO DE SALDO
                // =====================================

                if ($estoque->quantidade_atual < $itemInput['quantidade']) {

                    throw ValidationException::withMessages([
                        'estoque' => [
                            "Saldo insuficiente para o item ID {$estoque->item_id}."
                        ]
                    ]);
                }

                // =====================================
                // CRIA ITEM DA ENTREGA
                // =====================================

                EntregaItem::create([
                    'entrega_id' => $entrega->id,
                    'estoque_id' => $estoque->id,
                    'quantidade' => $itemInput['quantidade'],
                ]);

                // =====================================
                // BAIXA ESTOQUE
                // =====================================

                $estoque->decrement(
                    'quantidade_atual',
                    $itemInput['quantidade']
                );

                // =====================================
                // MOVIMENTAÇÃO DE ESTOQUE (TEXTO ADAPTADO)
                // =====================================

                $descricaoMovimento = $ehBaixaInterna
                    ? "Baixa Interna/Descarte #{$entrega->id} realizado. Motivo: {$request->observacoes}"
                    : "Entrega #{$entrega->id} realizada para beneficiário #{$request->beneficiario_id}";

                MovimentacaoEstoque::create([
                    'organizacao_id' => $user->organizacao_id,
                    'estoque_id' => $estoque->id,
                    'user_id' => $user->id,
                    'tipo_movimento' => 'SAIDA',
                    'quantidade' => $itemInput['quantidade'],
                    'origem_tipo' => 'ENTREGA',
                    'origem_id' => $entrega->id,
                    'data_movimentacao' => now(),
                    'observacoes' => $descricaoMovimento,
                ]);
            }

            // =========================================
            // LOG DE AUDITORIA (AÇÃO ADAPTADA)
            // =========================================

            LogAuditoria::create([
                'organizacao_id' => $user->organizacao_id,
                'user_id' => $user->id,
                'acao' => $ehBaixaInterna ? 'BAIXA_ESTOQUE_INTERNA' : 'ENTREGA_REALIZADA',
                'entidade_tipo' => 'entregas',
                'entidade_id' => $entrega->id,
                'dados_anteriores' => null,
                'dados_novos' => $request->all(),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'data_evento' => now(),
            ]);

            return $entrega;
        });

        $mensagemSucesso = is_null($entrega->beneficiario_id)
            ? 'Baixa de estoque processada com sucesso.'
            : 'Entrega processada com sucesso.';

        return response()->json([
            'message' => $mensagemSucesso,
            'data' => $entrega->load([
                'beneficiario',
                'operador',
                'itens.estoque.item',
            ]),
        ]);
    }
}
