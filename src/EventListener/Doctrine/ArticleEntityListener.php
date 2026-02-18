<?php

namespace App\EventListener\Doctrine;

use App\Entity\Article;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\Events;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Symfony\Bundle\SecurityBundle\Security;

// service listener pour une entité
//#[AsEntityListener(event: Events::prePersist, method: 'prePersist', entity: Article::class)]
//#[AsEntityListener(event: Events::preUpdate, method: 'preUpdate', entity: Article::class)]
class ArticleEntityListener
{

    public function __construct(private Security $security)
    {
    }

    public function prePersist(Article $article, LifecycleEventArgs $eventArgs): void
    {
        $article->setCreatedAt(new \DateTimeImmutable('now'));

        if ($this->security->getUser()) {
            #$article->setUser($user);
        }
    }

    public function preUpdate(Article $article, LifecycleEventArgs $eventArgs): void
    {
        $article->setUpdatedAt(new \DateTimeImmutable('now'));

        if ($this->security->getUser()) {
            #$article->setUser($user);
        }
    }
}
