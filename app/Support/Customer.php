<?php

namespace App\Support;

use App\Models\User;
use App\Services\CartService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

/**
 * The app has always tracked the signed-in user through session keys
 * (loginId, name, role), and the seller and admin pages still rely on them.
 * This keeps those keys and Laravel's auth guard (needed for "Remember me")
 * in step, and moves the guest cart into the account on sign-in.
 */
class Customer
{
    private static ?User $cached = null;

    public static function id(): ?int
    {
        $id = Session::get('loginId');

        return $id ? (int) $id : null;
    }

    public static function check(): bool
    {
        return static::id() !== null;
    }

    public static function user(): ?User
    {
        $id = static::id();
        if (! $id) {
            return null;
        }

        if (static::$cached?->id !== $id) {
            static::$cached = User::find($id);
        }

        return static::$cached;
    }

    public static function isAdmin(): bool
    {
        return Session::get('role') === 'admin';
    }

    public static function login(User $user, bool $remember = false): void
    {
        // Regenerating keeps the session data (the guest cart) but issues a
        // new id, which prevents session fixation.
        Session::regenerate();

        Auth::login($user, $remember);
        static::putSession($user);

        app(CartService::class)->mergeGuestCartInto($user->id);
    }

    /** Restores the session keys from a "Remember me" cookie. */
    public static function restoreFromRememberCookie(): bool
    {
        if (static::check()) {
            return true;
        }

        $user = Auth::user();
        if (! $user) {
            return false;
        }

        static::putSession($user);
        app(CartService::class)->mergeGuestCartInto($user->id);

        return true;
    }

    public static function logout(): void
    {
        Auth::logout();
        Session::forget(['loginId', 'name', 'role']);
        Session::invalidate();
        Session::regenerateToken();
        static::$cached = null;
    }

    public static function refreshSession(User $user): void
    {
        static::putSession($user);
    }

    private static function putSession(User $user): void
    {
        Session::put('loginId', $user->id);
        Session::put('name', $user->name);
        Session::put('role', $user->role);
        static::$cached = $user;
    }
}
