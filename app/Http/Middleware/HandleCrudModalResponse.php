<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleCrudModalResponse
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (
            $request->header('HX-Target') === 'crud-modal-content'
            && $response instanceof RedirectResponse
            && $request->session()->has('success')
            && ! $request->session()->has('errors')
        ) {
            return response('', 204)->header('HX-Trigger', 'crudSaved');
        }

        return $response;
    }
}
