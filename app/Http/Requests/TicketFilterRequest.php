<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use Illuminate\Validation\Rule;

class TicketFilterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(TicketStatus::values())],
            'priority' => ['nullable', Rule::in(TicketPriority::values())],
            'category_id' => ['nullable', 'integer', Rule::exists('categories', 'id')],
            'sort' => ['nullable', Rule::in(array_keys(Ticket::SORTS))],
        ];
    }
}
