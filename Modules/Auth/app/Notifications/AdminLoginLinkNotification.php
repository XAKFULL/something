<?php

namespace Modules\Auth\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\URL;

class AdminLoginLinkNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct() {}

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
     */
    public function toMail(object $notifiable): MailMessage
    {
        $loginUrl = $this->createUrl($notifiable);

        return (new MailMessage)
            ->subject(Lang::get('auth::notifications.login_link.subject'))
            ->greeting(Lang::get('auth::notifications.login_link.greeting'))
            ->line(Lang::get('auth::notifications.login_link.line_1'))
            ->action(Lang::get('auth::notifications.login_link.action'), $loginUrl)
            ->line(Lang::get('auth::notifications.login_link.line_2', [
                'count' => $this->validMinutes,
            ]))
            ->line(Lang::get('auth::notifications.login_link.line_3'))
            ->salutation(Lang::get('auth::notifications.signature'));
    }

    /**
     * Get the signed URL for direct login.
     */
    protected function createUrl(object $notifiable): string
    {
        return URL::temporarySignedRoute(
            config('auth.notifications.admin.login.link', route('auth.admins.login.verify')),
            now()->addMinutes((int) config('auth.notifications.admin.login.expire', 15)),
            [
                'email' => $notifiable->email,
            ],
            true
        );
    }
}
