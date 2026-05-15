<?php

namespace App\Http\Controllers\Api;

use App\Models\Beneficiario;
use App\Http\Requests\Api\BeneficiarioRequest;

class BeneficiarioController extends BaseController
{
    protected $model = Beneficiario::class;
    protected $request = BeneficiarioRequest::class;
}