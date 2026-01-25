<?php

namespace App\Http\Controllers\Mail;

use App\Http\Controllers\Controller;
use App\Http\Requests\checkCodeRequest;
use App\Http\Requests\mail\MailRequest;
use App\Jobs\CodeSecurityJob;
use App\Mail\CodeSecurity;
use App\Models\reset_password;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class MailController extends Controller
{
    public function sendCode(MailRequest $request)
    {
        try {
            $codigo = random_int(100000, 999999);
            reset_password::create([
                'email' => $request->validated('email'),
                'token' => Hash::make($codigo)
            ]);
            CodeSecurityJob::dispatch($request->validated()["email"], $codigo);
            return response()->json([
                'message' => 'Correo enviado'
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Error al enviar el correo',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    public function checkCode(checkCodeRequest $request)
    {
        try {
            //verifico si existe
            $codigoVerificar = reset_password::where('email', $request->validated('email'))
                ->where('code', $request->validated('code'))
                ->latest()
                ->firstOrFail();

            //verifico si no ha expirado
            if ($codigoVerificar->expires_at < now()) {
                return response()->json([
                    'message' => 'El código ha expirado'
                ], 400);
            }
            //verifico si el codigo es correcto
            if (
                !$codigoVerificar->email === $request->validated('email')
                && !Hash::check($request->validated('code'), $codigoVerificar->code)
            ) {
                return response()->json([
                    'message' => 'Código inválido'
                ], 400);
            }
            //marco el codigo como usado
            $codigoVerificar->update(["used_at" => now()]);
            $verifiedToken = Str::uuid()->toString();

            Cache::put(
                "password_reset_verified:{$verifiedToken}",
                $codigoVerificar->email,
                now()->addMinutes(10)
            );

            return response()->json([
                'verified_token' => $verifiedToken,
            ], 200);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Error al enviar el correo',
                'error' => $th->getMessage()
            ], 500);
        }
    }
}
