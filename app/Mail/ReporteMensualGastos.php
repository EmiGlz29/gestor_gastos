<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReporteMensualGastos extends Mailable
{
    use Queueable, SerializesModels;

    public $usuario;
    public $gastos;
    public $total;
    public $mes;

    /**
     * Create a new message instance.
     */
    public function __construct($usuario, $gastos, $total, $mes)
    {
        $this->usuario = $usuario;
        $this->gastos = $gastos;
        $this->total = $total;
        $this->mes = $mes;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Reporte Mensual Gastos -'. $this->mes 
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.reporte_mensual',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
