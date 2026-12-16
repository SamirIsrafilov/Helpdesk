<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Enums\TicketPriority;
use App\Models\Attachment;
use Illuminate\Validation\Rule;



class StoreTicketRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', \App\Models\Ticket::class);
    }


 
    public function rules(): array
    {
        return [
           'subject'=>['required','string','max:255'],
           'description'=>['required','string','max:5000'],
           'category_id'=>['required','integer',Rule::exists('categories','id')],
           'priority'=>['required', Rule::in(TicketPriority::values())],
           ...Attachment::uploadRules(),
        ];
    }

    public function messages():array{
        return[
            'subject.required'=>'Başlıq mütləqdir.',
            'description.required'=>'Təsvir mütləqdir.',
            'category_id.required'=>'Kateqoriya seçin.',
            'category_id.exists'=>'Seçilmiş kateqoriya tapılmadı.',
            'priority.in'=>'Yanlış prioritet.',
            ...Attachment::uploadMesages(),
        ];
    }
}
