<?php

// app/Notifications/Platform/TenantWelcomeNotification.php
namespace App\Notifications\Platform;

use App\Models\Platform\Tenant;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TenantWelcomeNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Tenant $tenant,
    ) {
        $this->queue = 'notifications';
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        // In local development APP_URL is http://127.0.0.1:8000
        // In production it builds from the tenant slug and platform domain
        if (app()->environment('local')) {
            $loginUrl = config('app.url') . '/login';
        } else {
            $loginUrl = "https://{$this->tenant->slug}." . config('app.platform_domain') . '/login';
        }

        return (new MailMessage)
            ->subject("Welcome to HavenOS — {$this->tenant->name}")
            ->greeting("Hello,")
            ->line("Your church **{$this->tenant->name}** has been successfully registered on HavenOS.")
            ->line("You have 30 days free trial to explore all features.")
            ->action('Go to your dashboard', $loginUrl)
            ->line('If you need any help, our support team is always available.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type'      => 'tenant_welcome',
            'tenant_id' => $this->tenant->id,
            'message'   => "Welcome to Haven. Your 30-day trial has started.",
        ];
    }
}