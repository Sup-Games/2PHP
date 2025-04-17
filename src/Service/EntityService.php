<?php

namespace App\Service;

use Doctrine\ORM\EntityManagerInterface;

class EntityService
{
    private EntityManagerInterface $entityManager;

    public function __construct(EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }

    public function findEntity(string $entityClass, int $id): ?object
    {
        return $this->entityManager->getRepository($entityClass)->find($id);
    }
}
