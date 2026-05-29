<?php

namespace App\Http\Controllers\Api;

use App\Models\Organizacao;
use App\Models\User;
use App\Http\Requests\Api\OrganizacaoRequest;
use App\Http\Resources\Api\OrganizacaoResource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Orion\Http\Requests\Request;

class OrganizacaoController extends OrionController
{
    /**
     * Fully-qualified model class name
     */
    protected $model = Organizacao::class;

    /**
     * Resource class
     */
    protected $resource = OrganizacaoResource::class;

    /**
     * Request class
     */
    protected $request = OrganizacaoRequest::class;

    /**
     * Relations to eager load by default
     */
    protected $with = [
        'usuarios',
    ];

    /**
     * Searchable fields
     */
    public function searchableBy(): array
    {
        return [
            'nome',
            'documento',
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
            'nome',
            'created_at',
        ];
    }

    protected function afterStore(Request $request, Model $entity)
    {
        /** @var Organizacao $entity */

        // Como o Request já garantiu a existência e a validação do nó...
        User::create([
            'organizacao_id' => $entity->id,
            'name' => $request->input('usuario.name'),
            'email' => $request->input('usuario.email'),
            'password' => Hash::make($request->input('usuario.password')),
        ]);
    }
}
