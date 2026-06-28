<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Attachment;

class SendEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $mailData;
    public $template;
    public $subject;
    public $attachmentFiles;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($mailData, $template, $subject)
    {
        $this->mailData = $mailData;
        $this->template = $template;
        $this->subject = $subject;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $view = 'Mail-Template.' . $this->template;
        return $this->subject($this->subject)->view($view);
    }

}
