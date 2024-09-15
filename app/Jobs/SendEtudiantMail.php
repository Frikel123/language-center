<?php

namespace App\Jobs;

use App\Mail\EtudiantMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Mail\Mailer;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendEtudiantMail implements ShouldQueue
{
    use Queueable;

    protected $emailSubject;
    protected $emailMessage;
    protected $etudiantEmail;
    protected $etudiantName;

    /**
     * Create a new job instance.
     */
    public function __construct($emailSubject, $emailMessage, $etudiantEmail, $etudiantName)
    {
        $this->emailSubject = $emailSubject;
        $this->emailMessage = $emailMessage;
        $this->etudiantEmail = $etudiantEmail;
        $this->etudiantName = $etudiantName;
    }

    /**
     * Execute the job.
     */
    public function handle(Mailer $mailer): void
    {
        $mailer->to($this->etudiantEmail)->send(new EtudiantMail($this->emailSubject, $this->emailMessage, $this->etudiantName));
    }
}
