<?php

namespace App;

use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Str;

/**
 * Identifies the browser playing. Every device gets its own random token in its session,
 * and games are tied to that token, so devices never share or touch each other's games.
 */
class GameOwner
{
    public const SESSION_KEY = 'game_owner';

    public function __construct(protected Session $session) {}

    public function token(): string
    {
        $token = $this->session->get(self::SESSION_KEY);

        if (! is_string($token) || $token === '') {
            $token = Str::random(40);
            $this->session->put(self::SESSION_KEY, $token);
        }

        return $token;
    }
}
