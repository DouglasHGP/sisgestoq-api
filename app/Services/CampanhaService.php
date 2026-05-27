<?php

namespace App\Services;

use App\Models\CampanhaMeta;
use App\Models\Item;
use Illuminate\Support\Facades\DB;

class CampanhaService
{
    /**
     * Atualiza metas da campanha conforme entrada de donativos.
     */
    public function atualizarProgressoMeta(
        int $campanhaId,
        int $itemId,
        float $quantidade
    ): void {
        $item = Item::find($itemId);

        if (!$item) {
            return;
        }

        $categoriaId = $item->categoria_item_id;

        CampanhaMeta::where('campanha_id', $campanhaId)
            ->where('item_id', $itemId)
            ->increment('quantidade_atingida', $quantidade);

        if ($categoriaId) {
            CampanhaMeta::where('campanha_id', $campanhaId)
                ->where('categoria_item_id', $categoriaId)
                ->increment('quantidade_atingida', $quantidade);
        }
    }

    /**
     * Reprocessa donativos antigos para uma meta recém criada.
     */
    public function puxarHistoricoDonativosParaMeta(CampanhaMeta $meta): void
    {
        $query = DB::table('donativo_itens')
            ->join('donativos', 'donativos.id', '=', 'donativo_itens.donativo_id')
            ->join('itens', 'itens.id', '=', 'donativo_itens.item_id')
            ->where('donativos.campanha_id', $meta->campanha_id);

        if ($meta->item_id) {
            $query->where('donativo_itens.item_id', $meta->item_id);
        } elseif ($meta->categoria_item_id) {
            $query->where('itens.categoria_item_id', $meta->categoria_item_id);
        } else {
            return;
        }

        $total = (float) $query->sum('donativo_itens.quantidade');

        $meta->update([
            'quantidade_atingida' => $total,
        ]);
    }
}
