<?php

namespace App\EventListener\Doctrine;

use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\Event\PrePersistEventArgs;
use Doctrine\ORM\Event\PreUpdateEventArgs;
use Doctrine\ORM\Events;
use Symfony\Bundle\SecurityBundle\Security;

#[AsDoctrineListener(event: Events::prePersist, priority: 500, connection: 'default')]
#[AsDoctrineListener(event: Events::preUpdate, priority: 500, connection: 'default')]
class EntityEditDateListener
{
    public function __construct(private Security $security)
    {
    }

    public function prePersist(PrePersistEventArgs $args): void
    {
        $entity = $args->getObject();

        if (!method_exists($entity, 'setCreatedAt')) {
            return;
        }

        $entity->setCreatedAt(new \DateTimeImmutable('now'));

        if (!method_exists($entity, 'setUser') && !$this->security->getUser()) {
            return;
        }
        #$article->setUser($user);
    }

    public function preUpdate(PreUpdateEventArgs $args): void
    {
        $entity = $args->getObject();

        if (!method_exists($entity, 'setUpdatedAt')) {
            return;
        }
        $entity->setUpdatedAt(new \DateTimeImmutable('now'));

        if (!method_exists($entity, 'setUser') && !$this->security->getUser()) {
            return;
        }
        #$article->setUser($user);
    }
}
