<?php

namespace App\Http\Controllers\AppAssociado;

use App\Http\Controllers\Controller;
use App\Models\AppAssociado\AppAssociado;
use Illuminate\Http\Request;

abstract class AppController extends Controller
{
    protected function associado(Request $request): AppAssociado
    {
        return $request->attributes->get('associado');
    }

    protected function erro(string $mensagem, int $status = 422)
    {
        return response()->json(['mensagem' => $mensagem], $status);
    }
}
