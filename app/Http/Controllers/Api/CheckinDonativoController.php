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
     * Retorna apenas os donativos com status de 'prometido' (pendentes) [cite: 17, 29]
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
     * Retorna os itens que foram prometidos naquele donativo específico 
     */
    public function itensPrometidos($id)
    {
        $donativo = Donativo::withoutGlobalScopes()->findOrFail($id);

        // Adicionamos o com o relacionamento do catálogo de itens (Arroz, Leite, etc)
        $itens = $donativo->itens()->with('item')->get();

        return response()->json($itens);
    }

    /**
     * Processa o check-in físico, atualiza o estoque e gera trilha de auditoria [cite: 29, 35]
     */
    public function checkin(Request $request, $id)
    {
        $request->validate([
            'itens' => 'required|array',
            'itens.*.item_id' => 'required|exists:itens,id',
            'itens.*.quantidade_recebida' => 'required|numeric|min:0.01',
            'itens.*.lote' => 'nullable|string',
            'itens.*.data_validade' => 'nullable|date',
        ]);

        $donativo = Donativo::findOrFail($id);

        if ($donativo->status !== 'prometido') {
            return response()->json(['message' => 'Este donativo já foi processado anteriormente.'], 400);
        }

        // Iniciando a transação segura
        DB::transaction(function () use ($request, $donativo) {
            $user = auth()->user();
            $organizacaoId = $user->organizacao_id; // Captura o tenant do usuário logado [cite: 56]

            foreach ($request->itens as $itemInput) {
                // 1. Atualiza ou vincula os dados reais na tabela pivot 'donativo_itens' [cite: 81]
                $donativo->itens()->updateOrCreate(
                    ['item_id' => $itemInput['item_id']],
                    [
                        'quantidade' => $itemInput['quantidade_recebida'],
                        'validade' => $itemInput['data_validade'] ?? null,
                        'observacoes' => 'Conferido no check-in físico.'
                    ]
                );

                // 2. Alimenta o estoque prateleira (Busca por Item + Lote para não misturar validades) [cite: 23]
                $estoque = Estoque::firstOrCreate(
                    [
                        'organizacao_id' => $organizacaoId,
                        'item_id' => $itemInput['item_id'],
                        'lote' => $itemInput['lote'] ?? 'GENERICO',
                    ],
                    [
                        'quantidade_atual' => 0,
                        'data_validade' => $itemInput['data_validade'] ?? null,
                    ]
                );

                // Soma o saldo recebido ao estoque atual [cite: 23, 29]
                $estoque->increment('quantidade_atual', $itemInput['quantidade_recebida']);

                // 3. Registra a movimentação histórica de ENTRADA (Trilha de auditoria imutável do estoque) [cite: 35, 50]
                MovimentacaoEstoque::create([
                    'organizacao_id' => $organizacaoId,
                    'estoque_id' => $estoque->id,
                    'item_id' => $itemInput['item_id'],
                    'usuario_id' => $user->id,
                    'tipo_movimento' => 'ENTRADA',
                    'origem_tipo' => 'DONATIVO',
                    'origem_id' => $donativo->id,
                    'quantidade' => $itemInput['quantidade_recebida'],
                    'data_movimentacao' => now(),
                    'observacoes' => "Check-in efetuado do donativo #{$donativo->id}"
                ]);
            }

            // 4. Muda o status do Donativo para encerrar a pendência 
            $donativo->update([
                'status' => 'recebido',
                'data_recebimento' => now()
            ]);

            // 5. Registra o Log de Auditoria Geral do Sistema [cite: 35]
            LogAuditoria::create([
                'organizacao_id' => $organizacaoId,
                'user_id'        => $user->id,
                'acao'           => 'CHECKIN_DONATIVO',
                'entidade_tipo'  => 'donativos',       // CORRIGIDO: mudado de tabela_afetada para entidade_tipo
                'entidade_id'    => $donativo->id,      // CORRIGIDO: mudado de registro_id para entidade_id (ou o nome correto da FK da sua tabela)
                'dados_novos'    => json_encode($request->itens), // CORRIGIDO: verifique se na sua migration é 'payload' ou 'payload_novo'
                'ip'             => $request->ip(),
                'user_agent'     => $request->userAgent(),
                'data_hora'      => now()               // Verifique se a coluna é data_hora ou se usa o created_at padrão
            ]);
        });

        return response()->json(['message' => 'Check-in realizado com sucesso e estoque atualizado!']);
    }
}
