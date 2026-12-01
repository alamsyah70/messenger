<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    protected $fillable = [
        'type',
        'name',
        'direct_key',
        'created_by',
    ];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'conversation_user'
        )->withPivot('last_read_at')
         ->withTimestamps();
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function latestMessage()
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    public function isMember(int $userId): bool
    {
        return $this->users()
            ->where('users.id', $userId)
            ->exists();
    }

    /**
     * Membuat kunci unik untuk pasangan user.
     * Contoh: user 5 dan 12 menjadi 5:12.
     */
    public static function makeDirectKey(int $userA, int $userB): string
    {
        $ids = [$userA, $userB];

        sort($ids);

        return implode(':', $ids);
    }
}
