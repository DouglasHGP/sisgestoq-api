<?php

namespace App\Services;

use App\Models\CampanhaMeta;
use App\Models\Item;

class CampanhaService
{
    /**
     * Incrementa o progresso das metas de uma campanha baseado em uma entrada física.
     */
    public function atualizarProgressoMeta(int $campanhaId, int $itemId, float $quantidade): void
    {
        $item = Item::find($itemId);
        if (!$item) {
            return;
        }

        $categoriaId = $item->categoria_item_id ?? $item->categoria_item_id;

        // 2. Busca e atualiza metas dessa campanha vinculadas ao ITEM específico
        CampanhaMeta::where('campanha_id', $campanhaId)
            ->where('item_id', $itemId)
            ->increment('quantidade_atingida', $quantidade);

        // 3. Busca e atualiza metas dessa campanha vinculadas à CATEGORIA do item
        if ($categoriaId) {
            CampanhaMeta::where('campanha_id', $campanhaId)
                ->where('categoria_item_id', $categoriaId) // Mapeia o ID da categoria na tabela de metas
                ->increment('quantidade_atingida', $quantidade);
        }
    }
}
