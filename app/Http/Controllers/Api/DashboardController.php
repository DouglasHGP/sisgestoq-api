<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Campanha;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $orgId = auth()->user()->organizacao_id;

        /*
        |--------------------------------------------------------------------------
        | KPIs
        |--------------------------------------------------------------------------
        */

        $totalEstoque = (float) DB::table('estoques')
            ->where('organizacao_id', $orgId)
            ->sum('quantidade_atual');

        $campanhasAtivas = Campanha::query()
            ->where('organizacao_id', $orgId)
            ->where('ativo', true)
            ->count();

        $itensCriticos = DB::table('estoques')
            ->join('itens', 'itens.id', '=', 'estoques.item_id')
            ->where('estoques.organizacao_id', $orgId)
            ->whereRaw('estoques.quantidade_atual < itens.estoque_minimo')
            ->count();

        $doacoesMes = (float) DB::table('movimentacao_estoques')
            ->where('organizacao_id', $orgId)
            ->where('tipo_movimento', 'ENTRADA')
            ->where('data_movimentacao', '>=', now()->subDays(30))
            ->sum('quantidade');

        /*
        |--------------------------------------------------------------------------
        | Fluxo de Estoque
        |--------------------------------------------------------------------------
        */

        $fluxoMensal = $this->getFluxoEstoqueSeisMeses($orgId);

        /*
        |--------------------------------------------------------------------------
        | Ranking de Campanhas
        |--------------------------------------------------------------------------
        */

        $rankingCampanhas = Campanha::query()
            ->where('organizacao_id', $orgId)
            ->with('metas')
            ->get()
            ->sortByDesc(fn($campanha) => $campanha->percentual_progresso)
            ->take(5)
            ->values()
            ->map(fn($campanha) => [
                'id' => $campanha->id,
                'nome' => $campanha->nome,
                'percentual_progresso' => $campanha->percentual_progresso,
                'ativo' => $campanha->ativo,
            ]);

        return response()->json([
            'kpis' => [
                'total_estoque' => $totalEstoque,
                'campanhas_ativas' => $campanhasAtivas,
                'itens_criticos' => $itensCriticos,
                'doacoes_mes' => $doacoesMes,
            ],
            'grafico_fluxo' => $fluxoMensal,
            'ranking_campanhas' => $rankingCampanhas,
        ]);
    }

    private function getFluxoEstoqueSeisMeses(int $orgId): array
    {
        $meses = [];
        $entradas = [];
        $saidas = [];

        for ($i = 5; $i >= 0; $i--) {

            $data = Carbon::now()->subMonths($i);

            $meses[] = ucfirst($data->translatedFormat('M'));

            $totalEntrada = DB::table('movimentacao_estoques')
                ->where('organizacao_id', $orgId)
                ->where('tipo_movimento', 'ENTRADA')
                ->whereMonth('data_movimentacao', $data->month)
                ->whereYear('data_movimentacao', $data->year)
                ->sum('quantidade');

            $totalSaida = DB::table('movimentacao_estoques')
                ->where('organizacao_id', $orgId)
                ->where('tipo_movimento', 'SAIDA')
                ->whereMonth('data_movimentacao', $data->month)
                ->whereYear('data_movimentacao', $data->year)
                ->sum('quantidade');

            $entradas[] = (float) $totalEntrada;
            $saidas[] = (float) $totalSaida;
        }

        return [
            'categorias' => $meses,
            'entradas' => $entradas,
            'saidas' => $saidas,
        ];
    }
}
