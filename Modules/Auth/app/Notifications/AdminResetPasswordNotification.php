<?php

namespace Modules\Auth\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Carbon;

class AdminResetPasswordNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        protected string $token,
        protected ?int $expireMinutes = null
    ) {
        $this->expireMinutes = $expireMinutes ?? config('auth-module.passwords.admin.expire', 60);
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param object $notifiable
     * @return MailMessage
     */
    public function toMail(object $notifiable): MailMessage
    {
        $resetUrl = $this->createUrl($notifiable);

        return (new MailMessage)
            ->subject(Lang::get('auth::notifications.reset_password.subject'))
            ->greeting(Lang::get('auth::notifications.reset_password.greeting'))
            ->line(Lang::get('auth::notifications.reset_password.line_1'))
            ->action(Lang::get('auth::notifications.reset_password.action'), $resetUrl)
            ->line(Lang::get('auth::notifications.reset_password.line_2', [
                'count' => $this->expireMinutes
            ]))
            ->line(Lang::get('auth::notifications.reset_password.line_3'))
            ->salutation(Lang::get('auth::notifications.signature'));
    }

    /**
     * Get the signed URL for password reset.
     */
    protected function createUrl(object $notifiable): string
    {
        return URL::temporarySignedRoute(
            'auth.admins.reset-password',
            now()->addMinutes($this->expireMinutes),
            [
                'token' => $this->token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ],
            false
        );
    }
}
