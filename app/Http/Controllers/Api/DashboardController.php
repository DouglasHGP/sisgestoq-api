<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $orgId = $user->organizacao_id;

        // ========================================================
        // 1. CARDS DE IMPACTO (KPIs)
        // ========================================================

        // Total físico atual em estoque
        $totalEstoque = (float) DB::table('estoques')
            ->where('organizacao_id', $orgId)
            ->sum('quantidade_atual');

        // Campanhas ativas hoje
        $campanhasAtivas = DB::table('campanhas')
            ->where('organizacao_id', $orgId)
            ->where('status', 'ativa') // ou o status correspondente
            ->count();

        // Quantidade de itens que operam abaixo do estoque mínimo
        $itensCriticos = DB::table('estoques')
            ->join('itens', 'itens.id', '=', 'estoques.item_id')
            ->where('estoques.organizacao_id', $orgId)
            ->whereRaw('estoques.quantidade_atual < itens.estoque_minimo')
            ->count();

        // Entradas de donativos nos últimos 30 dias
        $doacoesMes = (float) DB::table('donativo_itens')
            ->join('donativos', 'donativos.id', '=', 'donativo_itens.donativo_id')
            ->where('donativos.organizacao_id', $orgId)
            ->where('donativos.status', 'Recebido')
            ->where('donativos.created_at', '>=', now()->subDays(30))
            ->sum('donativo_itens.quantidade');

        // ========================================================
        // 2. GRÁFICO: ENTRADAS VS SAÍDAS (ÚLTIMOS 6 MESES)
        // ========================================================
        $fluxoMensal = $this->getFluxoEstoqueSeisMeses($orgId);

        // ========================================================
        // 3. RANKING DE CAMPANHAS E SEUS PROGRESSOS
        // ========================================================
        $rankingCampanhas = DB::table('campanhas')
            ->where('organizacao_id', $orgId)
            ->select('id', 'nome', 'progresso_global', 'status')
            ->orderBy('progresso_global', 'desc')
            ->limit(5)
            ->get();

        return response()->json([
            'kpis' => [
                'total_estoque' => $totalEstoque,
                'campanhas_ativas' => $campanhasAtivas,
                'itens_criticos' => $itensCriticos,
                'doacoes_mes' => $doacoesMes,
            ],
            'grafico_fluxo' => $fluxoMensal,
            'ranking_campanhas' => $rankingCampanhas
        ]);
    }

    private function getFluxoEstoqueSeisMeses($orgId)
    {
        $meses = [];
        $entradas = [];
        $saidas = [];

        for ($i = 5; $i >= 0; $i--) {
            $data = Carbon::now()->subMonths($i);
            $meses[] = $data->translatedFormat('M'); // Jan, Fev, Mar...

            // Soma entradas na tabela de movimentações desse mês
            $totalEntrada = DB::table('movimentacao_estoques')
                ->where('organizacao_id', $orgId)
                ->where('tipo_movimento', 'ENTRADA')
                ->whereMonth('data_movimentacao', $data->month)
                ->whereYear('data_movimentacao', $data->year)
                ->sum('quantidade');

            // Soma saídas (Entregas e Baixas Internas)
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
