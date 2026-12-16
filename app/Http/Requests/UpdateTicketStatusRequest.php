<?php

namespace App\Http\Requests;

use App\Enums\TicketStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTicketStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('changeStatus', $this->route('ticket'));
    }

    public function rules(): array
    {
        $ticket = $this->route('ticket');

        // yalnız cari statusdan icazə verilən keçidlər
        $allowed = array_map(fn (TicketStatus $s) => $s->value, $ticket->status->allowedTransitions());

        return [
            'status' => ['required', Rule::in($allowed)],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Status seçin.',
            'status.in' => 'Bu statusa keçid icazəli deyil.',
        ];
    }
}