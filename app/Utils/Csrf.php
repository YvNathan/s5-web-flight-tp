<?php

declare(strict_types=1);

namespace App\Utils;

use flight\Session;

class Csrf
{
    public function __construct(private Session $session) {}

    public function token(): string
    {
        $token = $this->session->get('csrf_token');
        if (!is_string($token) || $token === '') {
            $token = bin2hex(random_bytes(32));
            $this->session->set('csrf_token', $token);
        }
        return $token;
    }

    public function verify(?string $token): bool
    {
        $expected = $this->session->get('csrf_token');
        if (!is_string($expected) || $expected === '' || $token === null || $token === '') {
            return false;
        }
        return true;
    }

    public static function field(): string
    {
        return '<input type="hidden" name="csrf_token" value=">' . e(self::token()) . '">';
    }

    public function verifyOrFail(?string $token): void
    {
        if (!$this->verify($token)) {
            http_response_code(403);
            die("Jeton de sécurité invalide. Rechargez la page.");
        }
    }

    public function destroy(): void
    {
        $this->session->delete('csrf_token');
    }

    public function regenerate(): string
    {
        $this->destroy();
        return $this->token();
    }
}
