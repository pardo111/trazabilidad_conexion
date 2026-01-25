<?php

namespace App\Jobs;

use App\Mail\CrearUsuarioMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class CrearUsuarioJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public string $email,
        public string $nombre_usuario,
        public string $password_temp,
    )
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::to($this->email)->send(new CrearUsuarioMail(
            $this->nombre_usuario,
            $this->email,
            $this->password_temp
        ));
    }
}
