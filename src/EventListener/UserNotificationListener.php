<?php

namespace App\EventListener;

use App\Entity\Notification;
use App\Event\UserNotificationEvent;
use Doctrine\ORM\EntityManagerInterface;

class UserNotificationListener
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function onUserNotification(UserNotificationEvent $event): void
    {
        $notification = new Notification();
        $notification->setMessage($event->getMessage());
        $notification->setUser($event->getUser());

        $this->entityManager->persist($notification);
        $this->entityManager->flush();
    }
}
