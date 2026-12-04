<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;


class SendPurchaseRequisition extends Mailable
{
    use Queueable, SerializesModels;

    public $pengadaan;
    protected $pdfData;

    public function __construct($pengadaan, $pdfData)
    {
        $this->pengadaan = $pengadaan;
        $this->pdfData = $pdfData;
    }

    public function build()
    {
        return $this->subject('Permintaan Pembelian Resmi - ' . $this->pengadaan->kode_pengadaan)
                    ->view('emails.pr_notification')
                    ->attachData($this->pdfData, 'Permintaan-Pembelian-' . $this->pengadaan->kode_pengadaan . '.pdf', [
                        'mime' => 'application/pdf',
                    ]);
    }
}