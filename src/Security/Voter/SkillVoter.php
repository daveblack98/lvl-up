<?php

namespace App\Security\Voter;

use App\Entity\User;
use App\Entity\Skill;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Vote;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

final class SkillVoter extends Voter
{
    public const string EDIT = 'SKILL_EDIT';
    public const string VIEW = 'SKILL_VIEW';
    public const string DELETE = 'SKILL_DELETE';

    protected function supports(string $attribute, mixed $subject): bool
    {
        return in_array($attribute, [self::EDIT, self::VIEW, self::DELETE])
            && $subject instanceof Skill;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token, ?Vote $vote = null): bool
    {
        $user = $token->getUser();

        if (!$user instanceof User) {
            return false;
        }
        $skill = $subject;

        return match($attribute) {
            self::VIEW, self::EDIT => $skill->getUser() === $user,
            default => false,
        };
    }
}
