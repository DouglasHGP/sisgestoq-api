<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Donativo;
use App\Models\Estoque;
use App\Models\MovimentacaoEstoque;
use App\Models\LogAuditoria;

class CheckinDonativoController extends Controller
{
    /**
     * Lista apenas donativos pendentes de conferência
     */
    public function pendentes()
    {
        // O escopo global da Organização (multi-tenant) já agirá aqui automaticamente [cite: 56]
        $promessas = Donativo::where('status', 'prometido')
            ->orderBy('data_promessa', 'desc')
            ->get();

        return response()->json(['data' => $promessas]);
    }

    /**
     * Retorna os itens prometidos do donativo
     */
    public function itensPrometidos($id)
    {
        $donativo = Donativo::findOrFail($id);

        // Adicionamos o com o relacionamento do catálogo de itens (Arroz, Leite, etc)
        $itens = $donativo->itens()->with('item')->get();

        return response()->json($itens);
    }

    /**
     * Processa o check-in físico
     */
    public function checkin(Request $request, $id)
    {
        $request->validate([
            'itens' => 'required|array|min:1',
            'itens.*.item_id' => [
                'required',
                'exists:itens,id'
            ],
            'itens.*.quantidade_recebida' => [
                'required',
                'numeric',
                'min:0.01'
            ],
        ]);

        $donativo = Donativo::findOrFail($id);

        if ($donativo->status !== 'prometido') {
            return response()->json([
                'message' => 'Este donativo já foi processado.'
            ], 400);
        }

        // Iniciando a transação segura
        DB::transaction(function () use ($request, $donativo) {
            $user = auth()->user();
            $organizacaoId = $user->organizacao_id; // Captura o tenant do usuário logado [cite: 56]

            foreach ($request->itens as $itemInput) {

                /**
                 * Atualiza pivot do donativo
                 */
                $donativo->itens()->updateExistingPivot(
                    $itemInput['item_id'],
                    [
                        'quantidade' => $itemInput['quantidade_recebida'],
                    ]
                );

                /**
                 * Localiza ou cria o estoque consolidado
                 */
                $estoque = Estoque::firstOrCreate(
                    [
                        'organizacao_id' => $organizacaoId,
                        'item_id' => $itemInput['item_id'],
                    ],
                    [
                        'quantidade_atual' => 0,
                        'estoque_minimo' => 0,
                    ]
                );

                /**
                 * Incrementa saldo
                 */
                $estoque->increment(
                    'quantidade_atual',
                    $itemInput['quantidade_recebida']
                );

                /**
                 * Histórico da movimentação
                 */
                MovimentacaoEstoque::create([
                    'organizacao_id' => $organizacaoId,
                    'estoque_id' => $estoque->id,
                    'usuario_id' => $user->id,
                    'tipo_movimento' => 'ENTRADA',
                    'quantidade' => $itemInput['quantidade_recebida'],
                    'origem_tipo' => 'DONATIVO',
                    'origem_id' => $donativo->id,
                    'data_movimentacao' => now(),
                    'observacoes' => "Check-in do donativo #{$donativo->id}",
                ]);
            }

            /**
             * Finaliza donativo
             */
            $donativo->update([
                'status' => 'recebido',
                'data_recebimento' => now(),
            ]);

            /**
             * Auditoria
             */
            LogAuditoria::create([
                'organizacao_id' => $organizacaoId,
                'user_id' => $user->id,
                'acao' => 'CHECKIN_DONATIVO',
                'entidade_tipo' => 'donativos',
                'entidade_id' => $donativo->id,
                'dados_novos' => [
                    'status' => 'recebido',
                    'itens' => $request->itens,
                ],
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'data_evento' => now(),
            ]);
        });

        return response()->json(['message' => 'Check-in realizado com sucesso e estoque atualizado!']);
    }
}
