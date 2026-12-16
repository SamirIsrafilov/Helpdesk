<?php

namespace App\Http\Requests;

use App\Enums\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssignTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('assign', $this->route('ticket'));
    }

    public function rules(): array
    {
        return [
            // yalnız agent rolu olan istifadəçi; boş = təyinatı götür
            'assigned_to' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role', Role::Agent->value),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'assigned_to.exists' => 'Seçilmiş istifadəçi agent deyil.',
        ];
    }
}