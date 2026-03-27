<?php

namespace App\Domain\Skill;

use App\Entity\SkillLog;

class ProgressCalculator
{
    /**
     * @param SkillLog[] $logs
     */
    public function calculateProgress(array $logs, int $goalHours): int
    {
        if ($goalHours <= 0) {
            return 0;
        }

        $totalMinutes = 0;
        foreach ($logs as $log) {
            $totalMinutes += $log->getDuration() ?? 0;
        }

        $hours = $totalMinutes / 60;
        return (int) round(($hours / $goalHours) * 100);
    }
}
