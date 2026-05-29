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
            'cargo',
        ];
    }

    /**
     * Filterable fields
     */
    public function filterableBy(): array
    {
        return [
            'cargo',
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

    protected function buildIndexFetchQuery(Request $request, array $requestedRelations): Builder
    {
        return parent::buildIndexFetchQuery($request, $requestedRelations)
            ->where('organizacao_id', auth()->user()->organizacao_id)
            ->orderBy('name');
    }

    protected function afterStore(Request $request, Model $entity)
    {
        $request->merge([
            'organizacao_id' => auth()->user()->organizacao_id,
        ]);
    }

    protected function beforeUpdate(Request $request, $user)
    {
        abort_unless(
            $user->organizacao_id === auth()->user()->organizacao_id,
            403
        );
    }

    protected function beforeDestroy(Request $request, $user)
    {
        abort_unless(
            $user->organizacao_id === auth()->user()->organizacao_id,
            403
        );

        if ($user->id === auth()->id()) {
            abort(422, 'Você não pode remover seu próprio usuário.');
        }
    }
}
