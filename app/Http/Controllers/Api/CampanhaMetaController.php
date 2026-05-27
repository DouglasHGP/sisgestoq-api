<?php

namespace App\Http\Controllers\Api;

use App\Models\CampanhaMeta;
use App\Http\Requests\Api\CampanhaMetaRequest;
use App\Http\Resources\Api\CampanhaMetaResource;
use App\Services\CampanhaService;
use Illuminate\Database\Eloquent\Model;
use Orion\Http\Requests\Request;
use Override;

class CampanhaMetaController extends OrionController
{
    /**
     * Nome totalmente qualificado da classe da Model
     */
    protected $model = CampanhaMeta::class;

    /**
     * Classe do Resource (Transformador JSON)
     */
    protected $resource = CampanhaMetaResource::class;

    /**
     * Classe do FormRequest (Validações)
     */
    protected $request = CampanhaMetaRequest::class;

    /**
     * Relacionamentos que o Front-end pode solicitar dinamicamente via ?include=...
     */
    public function includes(): array
    {
        return [
            'campanha',
            'item',
            'categoria',
        ];
    }

    /**
     * Campos que o front pode usar na busca textual (?search[value]=...)
     */
    public function searchableBy(): array
    {
        return [
            'item.nome',
            'categoria.nome',
        ];
    }

    /**
     * Campos liberados para filtros exatos no backend
     */
    public function filterableBy(): array
    {
        return [
            'organizacao_id',
            'campanha_id',
            'item_id',
            'categoria_item_id',
        ];
    }

    /**
     * Campos liberados para ordenação na tabela do Quasar
     */
    public function sortableBy(): array
    {
        return [
            'id',
            'quantidade_objetivo',
            'quantidade_atingida',
            'created_at',
        ];
    }

    protected function afterStore(Request $request, Model $entity)
    {
        /** @var CampanhaMeta $entity */
        app(CampanhaService::class)->puxarHistoricoDonativosParaMeta($entity);
    }
}
