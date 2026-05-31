<?php

namespace App\Modules\Study\Domain\Enums;

enum AnswerDirection: string
{
    case FRONT_TO_BACK = 'front_to_back';
    case BACK_TO_FRONT = 'back_to_front';
}
