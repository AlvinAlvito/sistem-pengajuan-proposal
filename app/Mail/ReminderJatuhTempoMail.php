<?php

namespace App\Mail;

use App\Models\Nasabah;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReminderJatuhTempoMail extends Mailable
{
    use Queueable, SerializesModels;

    public $nasabah;

    public function __construct(Nasabah $nasabah)
    {
        $this->nasabah = $nasabah;
    }

    public function build()
    {
        return $this->subject('Peringatan Jatuh Tempo Pegadaian')
                    ->markdown('emails.reminder_jatuh_tempo');
    }
}
