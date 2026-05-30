<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\Campanha;
use App\Models\DonativoItem;
use App\Models\Entrega;
use Illuminate\Http\JsonResponse;

class PortalController extends Controller
{
    /**
     * Dados públicos exibidos na Home do portal.
     */
    public function dadosIniciais(): JsonResponse
    {
        /*
        |--------------------------------------------------------------------------
        | Métricas Gerais
        |--------------------------------------------------------------------------
        */

        $totalItensArrecadados = DonativoItem::sum('quantidade');

        $totalEntregasRealizadas = Entrega::count();

        $campanhasConcluidas = Campanha::query()
            ->where('ativo', false)
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Campanhas Ativas com Vínculo Institucional
        |--------------------------------------------------------------------------
        */

        $campanhas = Campanha::query()
            ->where('ativo', true)
            ->with([
                'organizacao',
                'metas.item.categoria',
            ])
            ->orderBy('data_fim')
            ->limit(6)
            ->get();

        $campanhasFormatadas = $campanhas->map(function ($campanha) {

            $itensDetalhados = $campanha->metas->map(function ($meta) {
                $nomeItem = $meta->item ? $meta->item->nome : 'Item não identificado';
                $unidade = $meta->item ? $meta->item->unidade_medida : 'un';

                $metaQuantidade = (float) $meta->quantidade_objetivo;
                $atualQuantidade = (float) $meta->quantidade_atingida;

                $porcentagem = $metaQuantidade > 0
                    ? round(($atualQuantidade / $metaQuantidade) * 100)
                    : 0;

                $nomeCategoria = $meta->item && $meta->item->categoria
                    ? $meta->item->categoria->nome
                    : 'Diversos';

                return [
                    'nome' => $nomeItem,
                    'unidade' => $unidade,
                    'meta' => $metaQuantidade,
                    'atual' => $atualQuantidade,
                    'porcentagem' => min($porcentagem, 100),
                    'categoria_nome' => $nomeCategoria,
                ];
            });

            $categoriasAgrupadas = [];

            foreach ($itensDetalhados as $item) {
                $cat = $item['categoria_nome'];

                if (!isset($categoriasAgrupadas[$cat])) {
                    $categoriasAgrupadas[$cat] = [
                        'nome' => $cat,
                        'meta' => 0,
                        'atual' => 0,
                    ];
                }

                $categoriasAgrupadas[$cat]['meta'] += $item['meta'];
                $categoriasAgrupadas[$cat]['atual'] += $item['atual'];
            }

            $categoriasFormatadas = array_map(function ($categoria) {
                $porcentagem = $categoria['meta'] > 0
                    ? round(($categoria['atual'] / $categoria['meta']) * 100)
                    : 0;

                $categoria['porcentagem'] = min($porcentagem, 100);
                return $categoria;
            }, array_values($categoriasAgrupadas));


            // Pega a organização vinculada
            $org = $campanha->organizacao;

            return [
                'id' => $campanha->id,
                'nome' => $campanha->nome,
                'descricao' => $campanha->descricao,
                'data_fim_formatada' => $campanha->data_fim
                    ? $campanha->data_fim->format('d/m/Y')
                    : 'Contínuo',
                'percentual_progresso' => $campanha->percentual_progresso,

                'categorias' => $categoriasFormatadas,
                'itens' => $itensDetalhados->values()->all(),

                'organizacao' => [
                    'nome' => $org ? $org->nome : 'Instituição Parceira',
                    'telefone' => $org && isset($org->telefone) ? $org->telefone : '- - -',
                    'endereco' => $org && isset($org->endereco) ? $org->endereco : 'Consulte a instituição para entrega física.',
                    'chave_pix' => $org && isset($org->chave_pix) ? $org->chave_pix : 'Invisível ou não informada',
                ]
            ];
        });

        return response()->json([
            'metricas' => [
                'itens_arrecadados' => number_format($totalItensArrecadados, 0, ',', '.'),
                'entregas_realizadas' => number_format($totalEntregasRealizadas, 0, ',', '.'),
                'campanhas_ativas' => number_format($campanhas->count(), 0, ',', '.'),
                'concluidas' => number_format($campanhasConcluidas, 0, ',', '.'),
            ],
            'campanhas' => $campanhasFormatadas,
        ]);
    }
}
