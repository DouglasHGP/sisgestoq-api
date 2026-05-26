<?php

namespace App\Exceptions;

use Illuminate\Database\QueryException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        $this->renderable(function (QueryException $e, $request) {
            if ($request->is('api/*')) {
                // Código 23000 cobre restrições de integridade no SQLite, MySQL e PostgreSQL
                if ($e->getCode() === '23000' || str_contains($e->getMessage(), 'foreign key constraint failed')) {
                    return response()->json([
                        'message' => 'Não é possível excluir este registro pois ele possui outros dados vinculados a ele.',
                        'error' => 'Integridade Referencial',
                        'code' => 'FOREIGN_KEY_VIOLATION'
                    ], Response::HTTP_CONFLICT); // Retorna HTTP 409
                }
            }
        });
    }
}
