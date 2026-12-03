<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Someone who signed up to the newsletter on the website (plugin: Newsletter Signup).
 *
 * @property int $id
 * @property string $email
 * @property string|null $source
 * @property string|null $ip
 * @property string $token
 * @property Carbon|null $unsubscribed_at
 */
class Subscriber extends Model
{
    protected $fillable = ['email', 'source', 'ip', 'token', 'unsubscribed_at'];

    protected function casts(): array
    {
        return ['unsubscribed_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::creating(function (Subscriber $subscriber) {
            $subscriber->token ??= Str::random(48);
        });
    }

    /** @param  Builder<Subscriber>  $query */
    public function scopeActive(Builder $query): void
    {
        $query->whereNull('unsubscribed_at');
    }

    public function unsubscribeUrl(): string
    {
        return route('newsletter.unsubscribe', $this->token);
    }
}
