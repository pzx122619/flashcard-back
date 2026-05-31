<?php

namespace App\Http\Requests;

use App\Kernel\DTO\ListRequest\PaginationDTO;
use App\Kernel\DTO\ListRequest\SortDTO;
use App\Kernel\Enums\SortDirectionEnum;
use Illuminate\Foundation\Http\FormRequest;

class ListRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'pagination.page' => ['required', 'integer', 'min:1'],
            'pagination.perPage' => ['required', 'integer', 'min:1', 'max:100'],
            'sort.by' => ['required', 'string'],
            'sort.direction' => ['required', 'string', 'in:asc,desc'],
        ];
    }

    public function getSortDTO(): SortDTO
    {
        return new SortDTO(
            by: $this->input('sort.by'),
            direction: SortDirectionEnum::from($this->input('sort.direction')),
        );
    }

    public function getPaginationDTO(): PaginationDTO
    {
        return new PaginationDTO(
            page: $this->input('pagination.page'),
            perPage: $this->input('pagination.perPage'),
        );
    }
}
