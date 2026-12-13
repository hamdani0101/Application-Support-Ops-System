<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_USER = 1;

    public const ROLE_OPS = 2;

    public const ROLE_ADMIN = 3;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name', 'email', 'password', 'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Role value => label.
     *
     * @return array<int, string>
     */
    public static function roleLabels(): array
    {
        return [
            self::ROLE_USER => 'User',
            self::ROLE_OPS => 'Ops',
            self::ROLE_ADMIN => 'Admin',
        ];
    }

    /**
     * Valid role values.
     *
     * @return list<int>
     */
    public static function roles(): array
    {
        return array_keys(self::roleLabels());
    }

    /**
     * Valid role values as strings, for the "in" validation rule.
     *
     * @return list<string>
     */
    public static function roleValues(): array
    {
        return array_map('strval', self::roles());
    }

    /**
     * The human-readable label for this user's role.
     */
    public function roleLabel(): string
    {
        return self::roleLabels()[(int) $this->role] ?? 'Unknown';
    }

    /**
     * CSS class for this user's role badge.
     */
    public function roleClass(): string
    {
        return 'pill pill-role-'.strtolower($this->roleLabel());
    }

    /**
     * Whether the user is an administrator.
     */
    public function isAdmin(): bool
    {
        return (int) $this->role >= self::ROLE_ADMIN;
    }

    /**
     * Whether the user belongs to operations/support (admins included).
     */
    public function isOps(): bool
    {
        return (int) $this->role >= self::ROLE_OPS;
    }

    /**
     * Tickets created by the user.
     */
    public function createdTickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'created_by');
    }

    /**
     * Tickets assigned to the user.
     */
    public function assignedTickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'assigned_to');
    }
}
