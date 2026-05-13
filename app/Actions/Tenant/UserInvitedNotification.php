<?php

// app/Notifications/Tenant/UserInvitedNotification.php

namespace App\Notifications\Tenant;

use App\Models\Platform\Tenant;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserInvitedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Tenant $tenant,
        public readonly string $token,
    ) {
        $this->queue = 'notifications';
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        // Build the invitation URL using the tenant's primary domain
        $domain = $this->tenant->domains()->where('is_primary', true)->first();
        $baseUrl = $domain
            ? "https://{$domain->domain}"
            : "https://{$this->tenant->slug}." . config('app.platform_domain');

        $acceptUrl = "{$baseUrl}/invitation/{$this->token}";

        return (new MailMessage)
            ->subject("You have been invited to {$this->tenant->name} on HavenOS")
            ->greeting("Hello!")
            ->line("You have been invited to join **{$this->tenant->name}** on HavenOS.")
            ->action('Accept invitation', $acceptUrl)
            ->line("This invitation link expires in 7 days.")
            ->line("If you did not expect this invitation, you can safely ignore this email.");
    }
}