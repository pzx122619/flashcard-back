<?php

namespace App\Modules\Study\Domain\Enums;

enum StudyLevel: string
{
    case UNKNOWN = 'unknown';
    case RECOGNIZED = 'recognized';
    case UNDERSTOOD = 'understood';
    case LEARNED = 'learned';

    /**
     * @return StudyLevel[]
     */
    public static function learning(): array
    {
        return [
            self::UNKNOWN,
            self::RECOGNIZED,
            self::UNDERSTOOD,
        ];
    }
}
