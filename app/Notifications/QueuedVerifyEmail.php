<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;

class QueuedVerifyEmail extends VerifyEmail implements ShouldQueue
{
    use Queueable;

    /**
     * Build the branded verification email.
     */
    public function toMail($notifiable): MailMessage
    {
        $verificationUrl = $this->verificationUrl($notifiable);
        $lang = $notifiable->lang ?? 'it';

        return (new MailMessage)
            ->subject($this->subjectFor($lang))
            ->view('emails.verify-email', [
                'url'  => $verificationUrl,
                'user' => $notifiable,
                'lang' => $lang,
            ]);
    }

    private function subjectFor(string $lang): string
    {
        return match ($lang) {
            'en' => 'Verify your Docum24 email',
            'es' => 'Verifica tu email de Docum24',
            default => 'Verifica la tua email Docum24',
        };
    }
}
