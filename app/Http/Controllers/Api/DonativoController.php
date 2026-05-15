<?php

namespace App\Http\Controllers\Api;

use App\Models\Donativo;
use App\Http\Requests\Api\DonativoRequest;
use App\Http\Resources\Api\DonativoResource;

class DonativoController extends OrionController
{
    protected $model = Donativo::class;
    protected $request = DonativoResource::class;

    /**
     * Define quais relações podem ser incluídas na resposta via ?include=
     */
    public function includes(): array
    {
        return ['itens', 'doador', 'campanha', 'itens.item'];
    }
}