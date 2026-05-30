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
                'metas.item',
                'metas.categoria',
            ])
            ->orderBy('data_fim')
            ->limit(6)
            ->get();

        $campanhasFormatadas = $campanhas->map(function ($campanha) {

            $categorias = $campanha->metas
                ->map(function ($meta) {

                    $nome = $meta->item
                        ? $meta->item->nome
                        : optional($meta->categoria)->nome;

                    $unidade = $meta->item ? $meta->item->unidade_medida : 'un';

                    $metaQuantidade = (float) $meta->quantidade_objetivo;
                    $atualQuantidade = (float) $meta->quantidade_atingida;

                    $porcentagem = $metaQuantidade > 0
                        ? round(($atualQuantidade / $metaQuantidade) * 100)
                        : 0;

                    return [
                        'nome' => $nome,
                        'unidade' => $unidade,
                        'meta' => $metaQuantidade,
                        'atual' => $atualQuantidade,
                        'porcentagem' => min($porcentagem, 100),
                    ];
                })
                ->values();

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
                'metas' => $categorias,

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
