<?php

namespace App\Http\Middleware;

use App\GameOwner;
use App\Models\Game;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Keeps a device inside its own game. Opening someone else's game link sends you to yours;
 * anything that would change their game is refused as if the game did not exist.
 */
class EnsureGameBelongsToDevice
{
    public function __construct(protected GameOwner $owner) {}

    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $game = $request->route('game');

        if ($game instanceof Game && ! $game->isOwnedBy($this->owner->token())) {
            if ($request->isMethod('GET')) {
                return to_route('game.show', Game::current($this->owner->token()));
            }

            abort(Response::HTTP_NOT_FOUND);
        }

        return $next($request);
    }
}
