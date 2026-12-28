<?php

use App\Models\User;
use App\Notifications\FollowUpReminder;
use Illuminate\Support\Facades\Notification;

beforeEach(fn () => Notification::fake());

test('a reminder is sent only once', function () {
    $user = User::factory()->create();
    $user->forceFill(['reminder_emails' => true])->save();
    createApplication($user, ['application_date' => now()->subDays(6)]);

    $this->artisan('applications:send-reminders')->assertSuccessful();
    $this->artisan('applications:send-reminders')->assertSuccessful();

    Notification::assertSentToTimes($user, FollowUpReminder::class, 1);
});

test('users who did not opt in get nothing', function () {
    $user = User::factory()->create();
    createApplication($user, ['application_date' => now()->subDays(6)]);

    $this->artisan('applications:send-reminders');

    Notification::assertNothingSent();
});
