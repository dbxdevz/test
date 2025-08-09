<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\LdspPrice;
use App\Models\Salary;
use App\Models\User;
use Illuminate\Http\Request;

class LdspController extends Controller
{
    public function index()
    {
        $users = User::where('role_id', User::LDSP)
            ->where('show', true)
            ->get();
        $ldsps = Job::where('ldsp_qty', '!=', null)
            ->with('users')
            ->orderBy('id', 'DESC')
            ->paginate(20);

        return view('admin.ldsp', compact('users', 'ldsps'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'users' => ['required'],
            'qty' => ['required']
        ]);

        $price = LdspPrice::find(1);

        $salary = $request->qty * $price->price;
        $users = $request->users;
        foreach ($users as $user){

            $job = Job::create([
                'user_id' => $user,
                'salary' => $salary,
                'ldsp_qty' => $request->qty,
                'ldsp_price' => $price->price,
            ]);

            $totalSalary = Salary::where('user_id', $user)->first();

            if ($totalSalary) {
                $job->old_salary = $totalSalary->total_salary;
                $totalSalary->total_salary = $totalSalary->total_salary + $salary;
                $totalSalary->save();

                $job->new_salary = $totalSalary->total_salary;
                $job->save();

            } else {
                Salary::create([
                    'user_id' => $user,
                    'total_salary' => $salary,
                ]);
            }
        }

        return back();
    }

    public function update($id, Request $request)
    {
        $request->validate([
            'old_price' => ['required'],
            'qty' => ['required']
        ]);

        $price = LdspPrice::find(1);
        $job = Job::where('id', $id)->first();
        $salary = $request->qty * $price->price;

        $totalSalary = Salary::where('user_id', $job->user_id)->first();
        $totalSalary->total_salary = $totalSalary->total_salary - $job->salary;
        $job->old_salary = $totalSalary->total_salary;
        $totalSalary->total_salary = $totalSalary->total_salary + $salary;
        $job->new_salary = $totalSalary->total_salary;
        $totalSalary->save();

        $job->salary = $salary;
        $job->ldsp_qty = $request->qty;
        $job->save();

        return back();
    }
}
