<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GetSallary;
use App\Models\Salary;
use App\Models\SetSalary;
use App\Models\User;
use Illuminate\Http\Request;

class SetMoneyController extends Controller
{
    public function index()
    {
        $setMoneies = SetSalary::with('users')
            ->orderBy('id', 'DESC')
            ->paginate(20);

        $users = User::where('role_id', '!=', 1)->get();

        return view('admin.office', compact('setMoneies', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'money' => ['required'],
        ]);

        SetSalary::create([
            'user_id' => $request->user_id,
            'sum' => $request->money,
        ]);

        $user = Salary::where('user_id', $request->user_id)->first();
        $user->total_salary = $user->total_salary + $request->money;
        $user->save();

        return back();
    }
}
