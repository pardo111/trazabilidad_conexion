<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RegistrarActividad
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$methods): Response
    {

        $ip = $request->ip() || "no se obtuvo la ip";
        $dispositivo = $request->userAgent() || "no se obtuvo el dispositivo";
        $token = $request->bearerToken();
        $method = $request->method();
        $id = Auth::user()->id;
        $endpoint = $request->fullUrl();

        DB::table('bitacora_usuarios')->insert([
            'ip' => $ip,
            'id_user' => $id,
            'method_http' => $method,
            'dispositivo' => $dispositivo,
            'token' => $token,
            'endpoint_consumido' => $endpoint,
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
        // dd('esto sale?');
        return $next($request);
    }
}
