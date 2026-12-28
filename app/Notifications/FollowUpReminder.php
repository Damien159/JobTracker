<?php

namespace App\Notifications;

use App\Models\Application;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Collection;

class FollowUpReminder extends Notification
{
    /** @param  Collection<int, Application>  $applications */
    public function __construct(public Collection $applications) {}

    /** @return array<int, string> */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject('Zeit zum Nachfragen')
            ->greeting('Hallo!')
            ->line('Zu diesen Bewerbungen hast du noch keine Rückmeldung:');

        foreach ($this->applications as $application) {
            $mail->line($application->company->name.': '.$application->job_title.' ('.$application->application_date->format('d.m.Y').')');
        }

        return $mail->action('Bewerbungen ansehen', route('applications.index'))->salutation('Dein JobTracker');
    }
}
