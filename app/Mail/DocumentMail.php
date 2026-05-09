<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Attachment;

class DocumentMail extends Mailable
{
    use Queueable, SerializesModels;
  public $order;
    /**
     * Create a new message instance.
     */
  public function __construct($order)
    {
        $this->order = $order;
    }

    public function build()
    {
        return $this->subject('Payment Successful - Your Document Copy - Order #' . $this->order->id)
            ->view('emails.document')
            ->with([
                'order' => $this->order
            ])
            ->attach(
                storage_path('app/public/' . $this->order->document->file_path),
                [
                    'as' => 'Document.pdf',
                    'mime' => 'application/pdf',
                ]
            );
    }
}
