<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Customer;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function login()
    {
        return view('auth.login', ['active' => 'login']);
    }

    public function signup()
    {
        return view('auth.login', ['active' => 'register']);
    }

    public function registervalidate(Request $request): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)->letters()->numbers()],
            'terms' => ['accepted'],
        ], [
            'email.unique' => 'An account with this email already exists. Try signing in instead.',
            'phone.regex' => 'Enter a valid contact number.',
            'terms.accepted' => 'Please accept the Terms and Conditions to continue.',
        ]);

        $user = $this->create($data);
        Customer::login($user);

        return $this->afterAuth($request, "Welcome to MS-O-Books, {$user->first_name}! Your account is ready.");
    }

    public function create(array $data): User
    {
        return User::create([
            'name' => $data['name'],
            'username' => $data['username'] ?? $this->uniqueUsername($data['email']),
            'phone' => $data['phone'],
            'email' => strtolower($data['email']),
            'password' => Hash::make($data['password']),
        ]);
    }

    public function loginvalidate(Request $request): JsonResponse|RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'max:190'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Enter your email address.',
            'password.required' => 'Enter your password.',
        ]);

        // Email is the sign-in name; usernames from the original app still work.
        $login = trim($request->input('email'));
        $user = User::where('email', strtolower($login))->orWhere('username', $login)->first();

        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            throw ValidationException::withMessages([
                'email' => 'That email and password combination is not correct.',
            ]);
        }

        Customer::login($user, $request->boolean('remember'));

        return $this->afterAuth($request, "Welcome back, {$user->first_name}!");
    }

    public function logout(): RedirectResponse
    {
        Customer::logout();

        return redirect()->route('home')->with('success', 'You have been signed out.');
    }

    /* ------------------------------------------------------------------ */
    /* Forgot / reset password                                            */
    /* ------------------------------------------------------------------ */

    public function forgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        try {
            Password::sendResetLink(['email' => strtolower($request->input('email'))]);
        } catch (\Throwable $e) {
            Log::error('Password reset email failed: ' . $e->getMessage());

            return back()->withInput()->with('fail', 'We could not send the email right now. Please try again later or contact us.');
        }

        // Same answer whether or not the address exists, so accounts cannot be probed.
        return back()->with('status', 'If an account exists for that email, a reset link is on its way. Check your inbox.');
    }

    public function resetPasswordForm(Request $request, string $token)
    {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)->letters()->numbers()],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill(['password' => Hash::make($password), 'remember_token' => Str::random(60)])->save();
                event(new PasswordReset($user));
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withInput($request->only('email'))->withErrors(['email' => __($status)]);
        }

        return redirect()->route('login')->with('success', 'Your password has been reset. You can sign in now.');
    }

    /* ------------------------------------------------------------------ */

    /** Where to go after signing in: the requested page, then checkout or account. */
    private function afterAuth(Request $request, string $message): JsonResponse|RedirectResponse
    {
        $target = $this->safeRedirect($request->input('redirect_to'))
            ?? session()->pull('url.intended')
            ?? route('account.index');

        if ($request->expectsJson()) {
            session()->flash('success', $message);

            return response()->json(['message' => $message, 'redirect' => $target]);
        }

        return redirect()->to($target)->with('success', $message);
    }

    private function safeRedirect(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        $host = parse_url($url, PHP_URL_HOST);
        if ($host === null && str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
            return url($url);
        }

        return $host === parse_url(url('/'), PHP_URL_HOST) ? $url : null;
    }

    private function uniqueUsername(string $email): string
    {
        $base = Str::slug(Str::before($email, '@'), '') ?: 'reader';
        $username = $base;
        $i = 1;
        while (User::where('username', $username)->exists()) {
            $username = $base . $i++;
        }

        return $username;
    }
}
