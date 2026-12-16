<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class UserRecoverPassword extends Mailable
{
    use Queueable, SerializesModels;

    /**
    *
    * dados para o mail
    *
    */
    public $data;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {

        $data = $this->data;

        if (isset($data['url'])) {
            $data['url'] = str_replace('\\', "/", $data['url']);
        }

        // UnidadeVinculadaAviso

        return $this->view('emails.UserRecoverPassword')->subject("Recuperacao de senha da Realvale")->with($data);
    }
}
