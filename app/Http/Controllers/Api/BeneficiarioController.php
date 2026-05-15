<?php

namespace App\Http\Controllers\Api;

use App\Models\Beneficiario;
use App\Http\Requests\Api\BeneficiarioRequest;

class BeneficiarioController extends OrionController
{
    protected $model = Beneficiario::class;
    protected $request = BeneficiarioRequest::class;
}