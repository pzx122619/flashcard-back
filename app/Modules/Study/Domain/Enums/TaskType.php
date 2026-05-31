<?php

namespace App\Modules\Study\Domain\Enums;

enum TaskType: string
{
    case FLASHCARD = 'flashcard';
    case TYPING = 'typing';
    case MULTIPLE_CHOICE = 'multiple_choice';
}
