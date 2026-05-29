<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\OnboardingRequest;
use App\Models\Organizacao;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class OnboardingController extends Controller
{
    public function store(OnboardingRequest $request): JsonResponse
    {
        $resultado = DB::transaction(function () use ($request) {

            $organizacao = Organizacao::create([
                'nome' => $request->nome,
                'documento' => $request->documento,
            ]);

            $usuario = User::create([
                'organizacao_id' => $organizacao->id,
                'name' => $request->input('usuario.name'),
                'email' => $request->input('usuario.email'),
                'password' => Hash::make(
                    $request->input('usuario.password')
                ),
            ]);

            return [
                'organizacao' => $organizacao,
                'usuario' => $usuario,
            ];
        });

        return response()->json([
            'message' => 'Organização criada com sucesso.',
            'data' => $resultado,
        ], 201);
    }
}
