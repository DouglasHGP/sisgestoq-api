<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Http\Requests\Api\UserRequest;
use App\Http\Resources\Api\UserResource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Orion\Http\Requests\Request;

class UserController extends OrionController
{
    /**
     * Fully-qualified model class name
     */
    protected $model = User::class;

    /**
     * Resource class
     */
    protected $resource = UserResource::class;

    /**
     * Request class
     */
    protected $request = UserRequest::class;

    /**
     * Relations to eager load by default
     */
    protected $with = [
        'organizacao',
    ];

    /**
     * Searchable fields
     */
    public function searchableBy(): array
    {
        return [
            'name',
            'email',
        ];
    }

    /**
     * Filterable fields
     */
    public function filterableBy(): array
    {
        return [
            'ativo',
        ];
    }

    /**
     * Sortable fields
     */
    public function sortableBy(): array
    {
        return [
            'id',
            'name',
            'email',
            'created_at',
        ];
    }

    /**
     * Restringe listagem ao tenant autenticado
     */
    protected function buildIndexFetchQuery(Request $request, array $requestedRelations): Builder
    {
        return parent::buildIndexFetchQuery($request, $requestedRelations)
            ->where('organizacao_id', auth()->user()->organizacao_id)
            ->orderBy('name');
    }

    /**
     * Restringe operações unitárias ao tenant autenticado
     */
    protected function buildFetchQuery(Request $request, array $requestedRelations): Builder
    {
        return parent::buildFetchQuery($request, $requestedRelations)
            ->where('organizacao_id', auth()->user()->organizacao_id);
    }

    /**
     * Injeta automaticamente a organização do usuário autenticado
     */
    protected function beforeStore(Request $request, Model $entity)
    {
        /** @var User $entity */

        $entity->organizacao_id = auth()->user()->organizacao_id;
    }

    /**
     * Atualiza senha apenas quando preenchida
     * O cast "hashed" da model faz o hash automaticamente
     */
    protected function beforeSave(Request $request, Model $entity)
    {
        /** @var User $entity */

        if ($request->filled('password')) {
            $entity->password = $request->password;
        } else {
            unset($entity->password);
        }
    }

    /**
     * Impede exclusão do próprio usuário autenticado
     */
    protected function beforeDestroy(Request $request, $user)
    {
        if ($user->id === auth()->id()) {
            abort(422, 'Você não pode remover seu próprio usuário.');
        }
    }
}
