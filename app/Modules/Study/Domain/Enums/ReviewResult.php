<?php

namespace App\Modules\Study\Domain\Enums;

enum ReviewResult: string
{
    case CORRECT = 'CORRECT';
    case INCORRECT = 'INCORRECT';
}
