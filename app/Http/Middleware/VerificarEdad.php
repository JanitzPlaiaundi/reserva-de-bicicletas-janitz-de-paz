<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarEdad
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {   
        if($request->user() && $request->user()->edad == null) {
            return redirect()->route('insertar.edad');
        }
        if($request->user()->edad < 18){
            return redirect()->route('acceso.denegado');
        }
        return $next($request);
    }
}
