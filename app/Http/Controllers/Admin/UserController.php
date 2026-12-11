<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Enums\Role;
use App\Http\Requests\Admin\UpdateUserRoleRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View{
        return view('admin.users.index',[
            'users'=> User::orderBy('name')->paginate(15),
        ]);
    }

    public function update(UpdateUserRoleRequest $request, User $user): RedirectResponse{
        // role $fillable-da yoxdur, ona görə birbaşa təyin edirik

        $user->role=Role::from($request->validated('role'));
        $user->save();

        return back()->with('success', "{$user->name} üçün rol dəyişdirildi.");
    }
}
