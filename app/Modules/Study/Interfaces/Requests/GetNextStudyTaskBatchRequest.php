<?php

namespace App\Modules\Study\Interfaces\Requests;

use App\Modules\Study\Application\UseCases\GetNextStudyTaskBatch\GetNextStudyTaskBatchDTO;
use Illuminate\Foundation\Http\FormRequest;

class GetNextStudyTaskBatchRequest extends FormRequest
{
    public function rules(): array
    {
        return [];
    }

    public function toDTO(): GetNextStudyTaskBatchDTO
    {
        return new GetNextStudyTaskBatchDTO(
            studySessionId: $this->route('studySessionId'),
        );
    }
}
