<?php

namespace App\Http\Controllers\Api;

use App\Models\Donativo;
use App\Http\Requests\Api\DonativoRequest;

class DonativoController extends OrionController
{
    protected $model = Donativo::class;
    protected $request = DonativoRequest::class;

    /**
     * Define quais relações podem ser incluídas na resposta via ?include=
     */
    public function includes(): array
    {
        return ['itens', 'doador', 'campanha', 'itens.item'];
    }
}