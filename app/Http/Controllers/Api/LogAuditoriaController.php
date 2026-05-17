<?php

namespace App\Http\Controllers\Api;

use App\Models\LogAuditoria;
use App\Http\Requests\Api\LogAuditoriaRequest;
use App\Http\Resources\Api\LogAuditoriaResource;

class LogAuditoriaController extends OrionController
{
    protected $model = LogAuditoria::class;
    protected $resource = LogAuditoriaResource::class;
}
