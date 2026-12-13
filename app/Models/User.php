<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Message;

#[Fillable(['name', 'email', 'phone', 'avatar_path', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function properties(): HasMany
    {
        return $this->hasMany(Property::class);
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }

    public function favoriteProperties(): BelongsToMany
    {
        return $this->belongsToMany(Property::class, 'property_favorites')->withTimestamps();
    }

    public function conversations(): Builder
    {
        return Conversation::query()
            ->where(function (Builder $query): void {
                $query->where('buyer_id', $this->getKey())
                    ->orWhere('seller_id', $this->getKey());
            });
    }

    public function unreadMessagesCount(): int
    {
        return Message::query()
            ->whereNull('read_at')
            ->where('sender_id', '<>', $this->getKey())
            ->whereHas('conversation', function (Builder $query): void {
                $query->where('buyer_id', $this->getKey())
                    ->orWhere('seller_id', $this->getKey());
            })
            ->count();
    }

    public static function normalizeMoroccanPhone(?string $phone): string
    {
        $normalized = preg_replace('/[\s().-]+/', '', trim((string) $phone)) ?? '';

        if (preg_match('/^0[5-7]\d{8}$/', $normalized) === 1) {
            return '+212'.substr($normalized, 1);
        }

        return $normalized;
    }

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
}
