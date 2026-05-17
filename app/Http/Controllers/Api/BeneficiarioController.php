<?php

namespace App\Http\Controllers\Api;

use App\Models\Beneficiario;
use App\Http\Requests\Api\BeneficiarioRequest;
use App\Http\Resources\Api\BeneficiarioResource;

class BeneficiarioController extends OrionController
{
    protected $model = Beneficiario::class;
    protected $resource = BeneficiarioResource::class;
}