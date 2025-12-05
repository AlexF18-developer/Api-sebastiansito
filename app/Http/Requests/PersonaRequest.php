<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Persona;

class CheckPersona
{
        /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // Verifica si se envió DNI
        $dni = $request->dni;

        if (!$dni) {
            return response()->json([
                'error' => 'Debe enviar el DNI.'
            ], 400);
        }

        // Buscar persona por DNI
        $persona = Persona::where('dni', $dni)->first();

        if (!$persona) {
            return response()->json([
                'error' => 'Persona no encontrada.',
            ], 404);
        }

        // Adjuntar la persona a la request
        $request->merge(['persona' => $persona]);

        return $next($request);
    }
}