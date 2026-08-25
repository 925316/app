<?php

use App\Models\Account;
use App\Notifications\Auth\QueuedResetPassword;
use App\Notifications\Auth\QueuedVerifyEmail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;

it('queues the email verification mail on registration', function () {
    expect(new QueuedVerifyEmail)->toBeInstanceOf(ShouldQueue::class);

    Notification::fake();

    $response = $this->post('/register', [
        'username' => 'queuedmail',
        'email' => 'queued@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertRedirect();

    Notification::assertSentTo(
        Account::where('email', 'queued@example.com')->firstOrFail(),
        QueuedVerifyEmail::class
    );
});

it('queues the password reset mail', function () {
    expect(new QueuedResetPassword('token'))->toBeInstanceOf(ShouldQueue::class);

    Notification::fake();

    $account = Account::factory()->create(['email' => 'reset@example.com']);

    $response = $this->post('/forgot-password', ['email' => 'reset@example.com']);

    $response->assertRedirect()->assertSessionHasNoErrors();

    Notification::assertSentTo($account, QueuedResetPassword::class);
});
