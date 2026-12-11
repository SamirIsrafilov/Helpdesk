<?php

namespace App\Http\Requests\Admin;

use App\Enums\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;



class UpdateUserRoleRequest extends FormRequest
{

 
    public function authorize(): bool
    {
       $target=$this->route('user');

       // Admin özünün və başqa adminin rolunu dəyişə bilməz

       return $target->isNot($this->user()) && ! $target->isAdmin();
    }

  
    public function rules(): array
    {
        return [
           // UI-dan admin təyin etmək olmaz, yalnız agent və customer
           'role'=> ['required', Rule::in([Role::Agent->value, Role::Customer->value])],
        ];
    }
}
