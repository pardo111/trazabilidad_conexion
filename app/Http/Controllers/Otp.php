<?php

namespace App\Http\Controllers;

use App\Models\password_reset_otps;
use App\Models\personas_module\User;
use App\Notifications\ResetPasswordOtpNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification as FacadesNotification;

class Otp extends Controller
{

    public function resetWithOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|string|size:6',
            'password' => 'required|min:8|confirmed'
        ]);

        $record = password_reset_otps::where('email', $request->email)->first();

        if (
            !$record ||
            now()->greaterThan($record->expires_at) ||
            !Hash::check($request->otp, $record->otp_hash)
        ) {
            optional($record)->increment('attempts');

            return response()->json([
                'message' => 'Código inválido o expirado'
            ], 422);
        }

        if ($record->attempts >= 5) {
            return response()->json([
                'message' => 'Demasiados intentos'
            ], 429);
        }

        $user = User::where('email', $request->email)->firstOrFail();
        $user->password = bcrypt($request->password);
        $user->save();

        $record->delete();

        return response()->json([
            'message' => 'Contraseña actualizada'
        ]);
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        // borrar códigos anteriores
        password_reset_otps::where('email', $request->email)->delete();

        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        password_reset_otps::create([
            'email' => $request->email,
            'otp_hash' => Hash::make($otp),
            'expires_at' => now()->addMinutes(10)
        ]);

        FacadesNotification::route('mail', $request->email)
            ->notify(new ResetPasswordOtpNotification($otp));

        return response()->json([
            'message' => 'Si el correo existe, se envió un código'
        ]);
    }
}
