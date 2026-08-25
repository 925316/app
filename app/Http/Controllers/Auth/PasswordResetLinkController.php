<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Notifications\Auth\QueuedResetPassword;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        // Send the password reset link through the queued notification so
        // SMTP latency never blocks this request.
        $status = Password::sendResetLink(
            $request->only('email'),
            function (Account $account, string $token): void {
                $account->notify(new QueuedResetPassword($token));
            }
        );

        return $status == Password::RESET_LINK_SENT
                    ? back()->with('status', __('We have emailed your password reset link.'))
                    : back()->withInput($request->only('email'))
                        ->withErrors(['email' => __($this->mapPasswordStatusToMessage($status))]);
    }

    private function mapPasswordStatusToMessage(string $status): string
    {
        return match ($status) {
            Password::INVALID_USER => 'We can\'t find a user with that email address.',
            Password::RESET_THROTTLED => 'Please wait before retrying.',
            default => $status,
        };
    }
}
