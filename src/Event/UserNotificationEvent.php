<?php

namespace App\Event;

use App\Entity\User;

class UserNotificationEvent
{
    public const NAME = 'user.notification';

    private User $user;
    private string $message;

    public function __construct(User $user, string $message)
    {
        $this->user = $user;
        $this->message = $message;
    }

    public function getUser(): User
    {
        return $this->user;
    }

    public function getMessage(): string
    {
        return $this->message;
    }
}
