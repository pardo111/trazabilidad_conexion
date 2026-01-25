<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CrearUsuarioMail extends Mailable
{
    use Queueable, SerializesModels;
  public string $nombre_usuario;
    public string $email_usuario;
    public string $password_temp;

    public function __construct(string $nombre_usuario, string $email_usuario, string $password_temp)
    {
        $this->nombre_usuario = $nombre_usuario;
        $this->email_usuario  = $email_usuario;
        $this->password_temp  = $password_temp;
    }

 
    public function build()
    {
        return $this->subject('tu usuario ha sido creado correctamente')
            ->html("
                    <body style='margin:0; padding:0; background-color:#f4f6f8; font-family: Arial, Helvetica, sans-serif;'>

<table width='100%' cellpadding='0' cellspacing='0' style='background-color:#f4f6f8; padding:20px 0;'>
    <tr>
        <td align='center'>

            <!-- Contenedor -->
            <table width='600' cellpadding='0' cellspacing='0' style='background-color:#ffffff; border-radius:8px; overflow:hidden;'>

                <!-- Header -->
                <tr>
                    <td style='background-color:#2563eb; padding:20px; text-align:center;'>
                        <h1 style='color:#ffffff; margin:0; font-size:24px;'>
                            ¡Bienvenido!
                        </h1>
                    </td>
                </tr>

                <!-- Contenido -->
                <tr>
                    <td style='padding:30px; color:#374151;'>
                        <p style='font-size:16px; margin:0 0 16px 0;'>
                            Hola <strong>{$this->nombre_usuario}</strong>,
                        </p>

                        <p style='font-size:15px; margin:0 0 16px 0; line-height:1.6;'>
                            Nos complace informarte que tu usuario ha sido
                            <strong>creado exitosamente</strong>.
                        </p>

                        <table width='100%' cellpadding='0' cellspacing='0' style='background-color:#f9fafb; border:1px solid #e5e7eb; border-radius:6px; margin:20px 0;'>
                            <tr>
                                <td style='padding:15px;'>
                                    <p style='margin:0; font-size:14px;'>
                                        <strong>Usuario:</strong> {$this->email_usuario}
                                    </p>
                                    <p style='margin:0; font-size:14px;'>
                                        <strong>Contraseña temporal:</strong> {$this->password_temp}
                                </td>
                            </tr>
                        </table>

                        <p style='font-size:14px; margin:0 0 24px 0; line-height:1.6;'>
                            Ya puedes acceder al sistema utilizando tus credenciales.
                        </p>

                       

                        <p style='font-size:13px; color:#6b7280; margin:24px 0 0 0; line-height:1.5;'>
                            Si no reconoces esta acción, por favor contacta al administrador del sistema.
                        </p>
                    </td>
                </tr>

                  

            </table>

        </td>
    </tr>
</table>

</body>
                    ");
    }
}
