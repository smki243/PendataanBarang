<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BarangCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    // WAJIB: deklarasi property
    public $barang;

    /**
     * Create a new message instance.
     */
    public function __construct($barang)
    {
        $this->barang = $barang;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Barang Baru Ditambahkan')
                    ->view('emails.barang-created')
                    ->with([
                        'barang' => $this->barang
                    ]);
    }
}
