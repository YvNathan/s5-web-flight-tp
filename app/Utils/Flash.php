<?php
declare(strict_types=1);

namespace App\Utils;

use flight\Session;

class Flash
{
    public function __construct(private Session $session)
    {
    }

    public function set(string $type, string $message): void
    {
        $messages = $this->session->get('flash_messages');
        if (!is_array($messages)) {
            $messages = [];
        }

        $messages[] = [
            'type' => $type,
            'message' => $message,
        ];

        $this->session->set('flash_messages', $messages);
    }

    public function getAll(): array
    {
        $messages = $this->session->get('flash_messages');
        $this->session->delete('flash_messages');

        return is_array($messages) ? $messages : [];
    }
}