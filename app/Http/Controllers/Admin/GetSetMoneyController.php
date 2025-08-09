<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GetSallary;
use App\Models\GetSetMoney;
use App\Models\Salary;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class GetSetMoneyController extends Controller
{
    public function index()
    {
        $salaries = GetSetMoney::with('users')
            ->orderBy('id', 'DESC')
            ->paginate(20);
        if(\request()->filter){
            $start = Carbon::parse(request()->start)->format('y.m.d');
            $end = Carbon::parse(request()->end)->format('y.m.d');

            $salaries = GetSetMoney::where('user_id', request()->filter)
                ->whereBetween('created_at', [$start, $end])
                ->orderBy('id', 'DESC')
                ->paginate(20);
        }

        $users = User::where('role_id', '!=', 1)
            ->orderBy('name', 'asc')
            ->get();

        return view('admin.office', compact('salaries', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'users' => ['required'],
            'money' => ['required'],
            'type' => ['required', 'boolean']
        ]);

        $users = $request->users;
        $money = $request->money;
        $type = $request->type;

        // set salary
        if($type){
            foreach ($users as $user) {
                $salary = Salary::where('user_id', $user)->first();
                if(!$salary){
                    $salary = Salary::create([
                        'user_id' => $user,
                        'total_salary' => 0,
                    ]);
                }

                $this->setMoney($user, $money, $type, $salary);
            }
            return back();
        }

        // get salary
        foreach ($users as $user) {
            $salary = Salary::where('user_id', $user)->first();
            if(!$salary){
                $salary = Salary::create([
                    'user_id' => $user,
                    'total_salary' => 0,
                ]);
            }

            $this->getMoney($user, $money, $type, $salary);
        }

        return back();
    }

    public function update($id, Request $request)
    {
        $request->validate([
            'old_sum' => ['required'],
            'money' => ['required'],
            'type' => ['required', 'boolean']
        ]);

        $salary = GetSetMoney::where('id', $id)->first();
        $salary->sum = $request->money;
        $salary->save();

        if($request->type){
            $userSalary = Salary::where('user_id', $salary->user_id)->first();
            $userSalary->total_salary = $userSalary->total_salary - $request->old_sum;
            $salary->old_salary = $userSalary->total_salary;
            $userSalary->total_salary = $userSalary->total_salary + $request->money;
            $salary->new_salary = $userSalary->total_salary;
            $userSalary->save();
            $salary->save();

            return back();
        }

        $userSalary = Salary::where('user_id', $salary->user_id)->first();
        $userSalary->total_salary = $userSalary->total_salary + $request->old_sum;
        $salary->old_salary = $userSalary->total_salary;
        $userSalary->total_salary = $userSalary->total_salary - $request->money;
        $salary->new_salary = $userSalary->total_salary;
        $userSalary->save();
        $salary->save();

        return back();
    }

    protected function setMoney($user, $money, $type, $salary){
        $setMoney = GetSetMoney::create([
            'user_id' => $user,
            'sum' => $money,
            'type' => $type,
            'moderator_id' => auth()->id(),
        ]);
        $setMoney->old_salary = $salary->total_salary;
        // set salary
        $salary->total_salary = $salary->total_salary + $money;
        $salary->save();
        $setMoney->new_salary = $salary->total_salary;
        $setMoney->save();
    }
    protected function getMoney($user, $money, $type, $salary){
        $getMoney = GetSetMoney::create([
            'user_id' => $user,
            'sum' => $money,
            'type' => $type,
            'moderator_id' => auth()->id(),
        ]);
        $getMoney->old_salary = $salary->total_salary;
        // get salary
        $salary->total_salary = $salary->total_salary - $money;
        $salary->save();
        $getMoney->new_salary = $salary->total_salary;
        $getMoney->save();
    }
}
