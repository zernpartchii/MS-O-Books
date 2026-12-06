<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable. "role" is deliberately not
     * fillable so a sign-up form can never grant admin rights.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'phone',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'users_id');
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class, 'users_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'users_id');
    }

    public function books(): HasMany
    {
        return $this->hasMany(Book::class, 'users_id');
    }

    public function getIsAdminAttribute(): bool
    {
        return $this->role === 'admin';
    }

    public function getFirstNameAttribute(): string
    {
        return explode(' ', trim($this->name))[0] ?: $this->name;
    }

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->name));
        $initials = mb_substr($parts[0] ?? '', 0, 1) . (count($parts) > 1 ? mb_substr(end($parts), 0, 1) : '');

        return mb_strtoupper($initials ?: '?');
    }

    public function hasPurchased(int $bookId): bool
    {
        return OrderItem::where('book_id', $bookId)
            ->whereHas('order', fn ($q) => $q->where('users_id', $this->id)->whereRaw('LOWER(status) != ?', ['cancelled']))
            ->exists();
    }
}
