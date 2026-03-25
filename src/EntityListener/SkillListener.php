<?php

namespace App\EntityListener;

use App\Entity\Skill;
use Symfony\Bundle\SecurityBundle\Security;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\Events;

#[AsEntityListener(event: Events::prePersist, method: 'prePersist', entity: Skill::class)]
class SkillListener
{
    public function __construct(
        private Security $security
    ) {}

    public function prePersist(Skill $skill): void
    {
        // Falls noch kein User gesetzt wurde, nimm den aktuell eingeloggten
        if (!$skill->getUser()) {
            $skill->setUser($this->security->getUser());
        }
    }
}
