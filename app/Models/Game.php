<?php

namespace App\Models;

use Database\Factories\GameFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * One play-through on one device. Each device (browser session) has its own games, see App\GameOwner.
 * "Restart" ends the current game and opens a fresh one, so spins and scores from earlier sessions
 * are kept for reference.
 *
 * @property int $id
 * @property string|null $owner
 * @property Carbon|null $ended_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['owner', 'ended_at'])]
class Game extends Model
{
    /** @use HasFactory<GameFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'ended_at' => 'datetime',
        ];
    }

    /**
     * @return HasMany<Spin, $this>
     */
    public function spins(): HasMany
    {
        return $this->hasMany(Spin::class);
    }

    /**
     * @return HasMany<Player, $this>
     */
    public function players(): HasMany
    {
        return $this->hasMany(Player::class)->orderBy('position');
    }

    /**
     * @param  Builder<Game>  $query
     */
    public function scopeInProgress(Builder $query): void
    {
        $query->whereNull('ended_at');
    }

    /**
     * @param  Builder<Game>  $query
     */
    public function scopeOwnedBy(Builder $query, string $owner): void
    {
        $query->where('owner', $owner);
    }

    public function isOwnedBy(string $owner): bool
    {
        return $owner !== '' && $this->owner === $owner;
    }

    public function hasEnded(): bool
    {
        return $this->ended_at !== null;
    }

    /**
     * The game this device is currently playing, opening a new one if there is none.
     */
    public static function current(string $owner): self
    {
        return self::query()->ownedBy($owner)->inProgress()->latest('id')->first()
            ?? self::query()->create(['owner' => $owner]);
    }

    /**
     * End this game and open a fresh one.
     */
    public function restart(): self
    {
        $this->update(['ended_at' => now()]);

        return self::query()->create(['owner' => $this->owner]);
    }
}
