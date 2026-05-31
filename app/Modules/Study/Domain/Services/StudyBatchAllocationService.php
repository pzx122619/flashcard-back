<?php

namespace App\Modules\Study\Domain\Services;

use App\Modules\Shared\Domain\ValueObjects\Percent;
use App\Modules\Study\Domain\ValueObjects\LevelCounts;
use App\Modules\Study\Domain\ValueObjects\StudyBatchAllocation;

class StudyBatchAllocationService
{
    public const MIN_UNKNOWN_PERCENT = 30;
    public const MIN_RECOGNIZED_PERCENT = 20;
    public function calculate(
        LevelCounts $levelCounts,
        int $batchSize
    ): StudyBatchAllocation {
        $minUnknownCount = (int) floor($batchSize * Percent::create(self::MIN_UNKNOWN_PERCENT)->getMultiplier());
        $minRecognizedCount = (int) floor($batchSize * Percent::create(self::MIN_RECOGNIZED_PERCENT)->getMultiplier());

        $freeBatchSize = $batchSize - $minUnknownCount - $minRecognizedCount;

        $recognizedPercent = $this->getPercentUsage($levelCounts->getTotalLearning(), $levelCounts->recognized);
        $understoodPercent = $this->getPercentUsage($levelCounts->getTotalLearning(), $levelCounts->understood);


        $understoodAllocation = min(floor($understoodPercent->getMultiplier() * $freeBatchSize), $levelCounts->understood);
        $recognizedAllocation = min($minRecognizedCount + (int) floor($freeBatchSize * $recognizedPercent->getMultiplier()), $levelCounts->recognized);
        $unknownAllocation = min($minUnknownCount + $freeBatchSize - $recognizedAllocation - $understoodAllocation, $levelCounts->unknown + $levelCounts->new);

        $quantityLeft = $batchSize - $recognizedAllocation - $understoodAllocation - $unknownAllocation;

        $recognizedAllocation = min($recognizedAllocation + $quantityLeft, $levelCounts->recognized);
        $quantityLeft = $batchSize - $recognizedAllocation - $understoodAllocation - $unknownAllocation;
        $understoodAllocation = min($understoodAllocation + $quantityLeft, $levelCounts->understood);

        return new StudyBatchAllocation(
            unknown: $unknownAllocation,
            recognized: $recognizedAllocation,
            understood: $understoodAllocation,
        );
    }

    private function getPercentUsage(int $totalLearning, int $unknown): Percent
    {
        if ($totalLearning === 0) {
            return Percent::create(0);
        }

        return Percent::create($unknown / $totalLearning * 100);
    }
}
