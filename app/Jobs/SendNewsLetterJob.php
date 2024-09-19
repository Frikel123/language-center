<?php
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailer;
use App\Mail\NewsLetterMail;

class SendNewsLetterJob implements ShouldQueue
{
    use Dispatchable, Queueable, SerializesModels;

    public string $email;
    public string $subject;
    public string $message;

    public function __construct(string $email, string $subject, string $message)
    {
        $this->email = $email;
        $this->subject = $subject;
        $this->message = $message;
    }

    /**
     * Execute the job.
     */
    public function handle(Mailer $mailer): void
    {
        $mailer->to($this->email)->send(new NewsLetterMail($this->subject, $this->message));
    }
}
