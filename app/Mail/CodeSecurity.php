<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CodeSecurity extends Mailable  
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public string $code
    )
    {
        //
    }

   
    public function build()
    {
        return $this->subject('Código de Seguridad')
                    ->html("<h1>Código de Seguridad: {$this->code}</h1>");
    }
   

  
}
