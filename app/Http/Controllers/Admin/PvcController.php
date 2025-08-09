<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\LdspPrice;
use App\Models\PvcPrice;
use App\Models\Salary;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PvcController extends Controller
{
    public function index()
    {
        $users = User::where('role_id', User::PVC)->get();
        $pvcs = Job::where('pvc_m', '!=', null)
            ->with('users')
            ->orderBy('id', 'DESC')
            ->paginate(20);

        $users_count = User::where('role_id', User::PVC)
            ->where('show', true)
            ->get()
            ->count();

        $price = PvcPrice::find(1)->price / $users_count;

        return view('admin.pvc', compact('users', 'pvcs', 'price'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'users' => ['required'],
            'qty' => ['required'],
            'sum' => ['required']
        ]);

        $users = $request->users;
        $salary = $request->sum;

        foreach ($users as $user){
            $job = Job::create([
                'user_id' => $user,
                'salary' => $salary,
                'pvc_m' => $request->qty,
            ]);

            $totalSalary = Salary::where('user_id', $user)->first();

            if($totalSalary){
                $job->old_salary = $totalSalary->total_salary;
                $totalSalary->total_salary = $totalSalary->total_salary + $salary;
                $job->new_salary = $totalSalary->total_salary;
                $totalSalary->save();
                $job->save();
            }else{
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
            'qty' => ['required'],
            'sum' => ['required'],
        ]);

        $job = Job::where('id', $id)->first();

        $salary = $request->sum;

        $totalSalary = Salary::where('user_id', $job->user_id)->first();
        $totalSalary->total_salary = $totalSalary->total_salary - $job->salary;
        $job->old_salary = $totalSalary->total_salary;
        $totalSalary->total_salary = $totalSalary->total_salary + $salary;
        $job->new_salary = $totalSalary->total_salary;
        $job->save();
        $totalSalary->save();

        $job->salary = $salary;
        $job->pvc_m = $request->qty;
        $job->save();

        return back();
    }

    public function bonus(Request $request)
    {
        $request->validate([
            'start' => ['date'],
            'end' => ['date']
        ]);

        $start = Carbon::parse($request->start)->format('y.m.d');
        $end = Carbon::parse($request->end)->format('y.m.d');

        $users = User::where('role_id', User::PVC)
            ->where('show', true)
            ->withSum(['pvcs' => function($q) use ($start, $end){
                $q->whereBetween('created_at', [$start, $end])
                    ->selectRaw('user_id, SUM(salary) as total_salary')
                    ->groupBy('user_id');
            }], 'salary')
            ->get();

        return view('admin.bonus', compact('users'));
    }
}
