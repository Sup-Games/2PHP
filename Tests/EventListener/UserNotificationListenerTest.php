<?php

namespace App\Tests\EventListener;

use App\Entity\Notification;
use App\Entity\User;
use App\Event\UserNotificationEvent;
use App\EventListener\UserNotificationListener;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;

class UserNotificationListenerTest extends TestCase
{
    public function testOnUserNotification(): void
    {
        $user = new User();
        $event = new UserNotificationEvent($user, 'Test notification');

        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects($this->once())->method('persist')->with($this->isInstanceOf(Notification::class));
        $entityManager->expects($this->once())->method('flush');

        $listener = new UserNotificationListener($entityManager instanceof EntityManagerInterface ? $entityManager : null);
        $listener->onUserNotification($event);
    }
}
