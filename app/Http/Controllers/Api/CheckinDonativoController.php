<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Donativo;
use App\Models\DonativoItem;
use App\Models\Estoque;
use App\Models\MovimentacaoEstoque;
use App\Models\LogAuditoria;
use App\Services\CampanhaService;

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
            $organizacaoId = $user->organizacao_id;

            // Instancia o CampanhaService
            $campanhaService = app(CampanhaService::class);

            foreach ($request->itens as $itemInput) {

                /**
                 * Atualiza pivot do donativo
                 */
                $donativo->itens()
                    ->where('item_id', $itemInput['item_id'])
                    ->update([
                        'quantidade' => $itemInput['quantidade_recebida'],
                    ]);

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
                    'user_id' => $user->id,
                    'tipo_movimento' => 'ENTRADA',
                    'quantidade' => $itemInput['quantidade_recebida'],
                    'origem_tipo' => 'DONATIVO',
                    'origem_id' => $donativo->id,
                    'data_movimentacao' => now(),
                    'observacoes' => "Check-in do donativo #{$donativo->id}",
                ]);

                /**
                 * Se o donativo estiver vinculado a uma campanha,
                 * incrementa automaticamente o progresso da meta correspondente!
                 */
                if (!empty($donativo->campanha_id)) {
                    $campanhaService->atualizarProgressoMeta(
                        (int) $donativo->campanha_id,
                        (int) $itemInput['item_id'],
                        (float) $itemInput['quantidade_recebida']
                    );
                }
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

    /**
     * Registra uma doação e realiza o check-in automaticamente
     */
    public function checkinImediato(Request $request)
    {
        $request->validate([
            'doador_id' => [
                'required',
                'exists:doadores,id'
            ],
            'campanha_id' => [
                'nullable',
                'exists:campanhas,id'
            ],
            'observacoes' => [
                'nullable',
                'string'
            ],
            'itens' => [
                'required',
                'array',
                'min:1'
            ],
            'itens.*.item_id' => [
                'required',
                'exists:itens,id'
            ],
            'itens.*.quantidade' => [
                'required',
                'numeric',
                'min:0.01'
            ],
        ]);

        $user = auth()->user();

        /**
         * Transação principal
         */
        $donativo = DB::transaction(function () use ($request, $user) {

            /**
             * Cria o donativo inicialmente como prometido, injetando o campanha_id se fornecido
             */
            $donativo = Donativo::create([
                'organizacao_id' => $user->organizacao_id,
                'doador_id' => $request->doador_id,
                'campanha_id' => $request->campanha_id,
                'observacoes' => $request->observacoes,
                'status' => 'prometido',
                'data_promessa' => now(),
            ]);

            /**
             * Cria os itens do donativo
             */
            foreach ($request->itens as $item) {
                DonativoItem::create([
                    'donativo_id' => $donativo->id,
                    'item_id' => $item['item_id'],
                    'quantidade' => $item['quantidade'],
                ]);
            }

            return $donativo;
        });

        /**
         * Reaproveita o controller já existente
         */
        $checkinController = resolve(self::class);

        $payloadCheckin = new Request([
            'itens' => collect($request->itens)
                ->map(function ($item) {
                    return [
                        'item_id' => $item['item_id'],
                        'quantidade_recebida' => $item['quantidade'],
                    ];
                })
                ->values()
                ->toArray()
        ]);

        /**
         * Preserva usuário autenticado
         */
        $payloadCheckin->setUserResolver(function () use ($user) {
            return $user;
        });

        /**
         * Preserva metadados HTTP da requisição original
         */
        $payloadCheckin->server->add([
            'REMOTE_ADDR' => $request->ip(),
            'HTTP_USER_AGENT' => $request->userAgent(),
        ]);

        /**
         * Executa check-in automático
         * Quando este método rodar, ele vai herdar o $donativo->campanha_id que acabamos de salvar.
         */
        $checkinController->checkin(
            $payloadCheckin,
            $donativo->id
        );

        return response()->json([
            'message' => 'Doação recebida e estoque atualizado com sucesso!',
            'data' => $donativo->fresh(),
        ]);
    }
}
