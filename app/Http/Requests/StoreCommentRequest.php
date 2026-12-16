<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Attachment;


class StoreCommentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('comment', $this->route('ticket'));
    }

   


    public function rules(): array
    {
        return [
            'body'=>['required','string','max:5000'],
            'is_internal'=>['nullable','boolean'],
            ...Attachment::uploadRules(),
        ];
    }


    public function mesages() : array {
        return [
            'body.required'=>'Mesaj metni mutleqdir.',
            ...Attachment::uploadMesages(),
        ];
    }
}
