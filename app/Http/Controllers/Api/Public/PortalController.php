<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\Campanha;
use App\Models\MovimentacaoEstoque;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    /**
     * Consolida e entrega as métricas e campanhas para o portal público.
     * Rota anônima e fora do middleware de autenticação.
     */
    public function dadosIniciais(): JsonResponse
    {
        // 1. TRANSPARÊNCIA: Contadores Gerais (Últimos 30 dias para dar dinamismo)
        $totalItensArrecadados = (float) MovimentacaoEstoque::where('tipo_movimento', 'ENTRADA')
            ->where('data_movimentacao', '>=', now()->subDays(30))
            ->sum('quantidade');

        $totalEntregasRealizadas = (int) MovimentacaoEstoque::where('tipo_movimento', 'SAIDA')
            ->where('data_movimentacao', '>=', now()->subDays(30))
            ->count();

        // Total histórico de campanhas que a instituição já realizou com sucesso
        $campanhasConcluidas = (int) Campanha::where('status', 'Concluída')->count();


        // 2. CAMPANHAS ATIVAS: Busca as mobilizações atuais com os itens necessários
        $campanhasAtivas = Campanha::where('status', 'Ativa')
            ->with(['itens.item.categoria']) // Carrega a árvore: Campanha -> ItensNecessários -> Cad de Item -> Categoria
            ->latest()
            ->take(3) // Traz as 3 principais em destaque
            ->get();

        // 3. AGRUPAMENTO POR CATEGORIA: Formata as campanhas atendendo à premissa de visual limpo
        $campanhasFormatadas = $campanhasAtivas->map(function ($campanha) {

            // Vamos agrupar todos os itens da campanha pela categoria deles
            $categoriasAgrupadas = [];

            foreach ($campanha->itens as $subItem) {
                $itemOriginal = $subItem->item;

                // Se o item não tiver categoria por algum motivo, jogamos em "Diversos"
                $nomeCategoria = $itemOriginal && $itemOriginal->categoria
                    ? $itemOriginal->categoria->nome
                    : 'Diversos';

                if (!isset($categoriasAgrupadas[$nomeCategoria])) {
                    $categoriasAgrupadas[$nomeCategoria] = [
                        'nome' => $nomeCategoria,
                        'meta' => 0,
                        'atual' => 0,
                    ];
                }

                // Soma as metas daquele item específico para a meta macro da Categoria
                $categoriasAgrupadas[$nomeCategoria]['meta'] += (float) $subItem->quantidade_meta;

                // No futuro, aqui você somará o saldo atual arrecadado vindo do estoque para este item
                $categoriasAgrupadas[$nomeCategoria]['atual'] += (float) ($subItem->quantidade_arrecadada ?? 0);
            }

            // Calcula a porcentagem de progresso de cada categoria de forma segura
            $categoriasFormatadas = array_map(function ($cat) {
                $porcentagem = $cat['meta'] > 0
                    ? round(($cat['atual'] / $cat['meta']) * 100)
                    : 0;

                // Garante que a barra não estoure 100% visualmente se arrecadar a mais
                $cat['porcentagem'] = min($porcentagem, 100);
                return $cat;
            }, array_values($categoriasAgrupadas));

            return [
                'id' => $campanha->id,
                'nome' => $campanha->nome,
                'descricao' => $campanha->descricao,
                'data_fim_formatada' => $campanha->data_fim ? $campanha->data_fim->format('d/m/Y') : 'Contínuo',
                'categorias' => $categoriasFormatadas, // Injeta o array limpo agrupado
            ];
        });

        // Retorna o payload estruturado exatamente como o Quasar espera ler
        return response()->json([
            'metricas' => [
                'arrecadados' => number_format($totalItensArrecadados, 0, ',', '.'),
                'entregas' => number_format($totalEntregasRealizadas, 0, ',', '.'),
                'concluidas' => $campanhasConcluidas,
            ],
            'campanhas' => $campanhasFormatadas,
        ]);
    }
}
