<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Notifications\FollowUpReminder;
use Illuminate\Console\Command;

class SendFollowUpReminders extends Command
{
    protected $signature = 'applications:send-reminders';

    protected $description = 'Erinnert per E-Mail an Bewerbungen ohne Rückmeldung';

    public function handle(): int
    {
        User::where('reminder_emails', true)->whereNotNull('email_verified_at')->each(function (User $user) {
            $applications = $user->applications()
                ->awaitingReply()
                ->whereNull('reminder_sent_at')
                ->with('company')
                ->get();

            if ($applications->isEmpty()) {
                return;
            }

            $user->notify(new FollowUpReminder($applications));

            // Jede Bewerbung wird nur einmal erinnert
            $applications->toQuery()->update(['reminder_sent_at' => now()]);
        });

        return self::SUCCESS;
    }
}
