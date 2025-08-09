<?php

namespace App\Http\Controllers;

use App\Models\GetSallary;
use App\Models\GetSetMoney;
use App\Models\Job;
use App\Models\LdspPrice;
use App\Models\PvcPrice;
use App\Models\Salary;
use App\Models\User;
use Illuminate\Http\Request;
use TCG\Voyager\Models\Role;

class AdminController extends Controller
{
    public function ldsp()
    {
        $users = User::where('role_id', User::LDSP)->get();
        $ldsps = Job::where('ldsp_qty', '!=', null)->with('users')->get();

        return view('admin.ldsp', compact('users', 'ldsps'));
    }

    public function pvc()
    {
        $users = User::where('role_id', User::PVC)->get();
        $pvcs = Job::where('pvc_m', '!=', null)->with('users')->get();
        $price = PvcPrice::find(1)->price / 4;

        return view('admin.pvc', compact('users', 'pvcs', 'price'));
    }

    public function office()
    {
        return view('admin.office');
    }

    public function salary()
    {
        $users = User::with('salary')->orderBy('name')->get();

        return view('admin.salary', compact('users'));
    }

    public function officeSalary()
    {
        $users = User::where('role_id', User::OFFICE)
            ->where('show', '!=', false)
            ->orWhere('role_id', User::MODERATOR)
            ->orderBy('name')
            ->get();

        return view('admin.officeSalary', compact('users'));
    }

    public function officeSalaryUpdate(User $user, Request $request)
    {
        $user->office_salary = $request->salary;
        $user->start_date = $request->start_date;
        $user->save();

        return back();
    }

    public function officeSalarySet()
    {
        $users = User::where('role_id', User::OFFICE)
            ->orWhere('role_id', User::MODERATOR)
            ->orderBy('name')
            ->where('show', true)
            ->get();

        foreach ($users as $user){
                $salary = Salary::where('user_id', $user->id)->first();
                if(!$salary){
                    $salary = Salary::create([
                        'user_id' => $user,
                        'total_salary' => 0,
                    ]);
                }

                $this->setMoney($user->id, $user->office_salary, 1, $salary);
        }

        return back();
    }

    public function destroyUser($id)
    {
        $user = User::find($id);

        if($user->show){
            $user->show = false;
            $user->save();

            return back();
        }
        $user->show = true;
        $user->save();

        return back();
    }

    public function backup()
    {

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
}
