<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SalaryController extends Controller
{
    public function ldsp()
    {
        $ldsps = Job::where('user_id', auth()->id())
            ->where('ldsp_qty', '!=', null)
            ->orderBy('id', 'DESC')
            ->paginate(20);

        return view('ldsp.index', compact('ldsps'));
    }

    public function pvc()
    {
        $pvcs = Job::where('user_id', auth()->id())
            ->where('pvc_m', '!=', null)
            ->orderBy('id', 'DESC')
            ->paginate(20);

        return view('pvc.index', compact('pvcs'));
    }

    public function bonus(Request $request)
    {
        $request->validate([
            'start' => ['date'],
            'end' => ['date']
        ]);

        $start = Carbon::parse($request->start)->format('y.m.d');
        $end = Carbon::parse($request->end)->format('y.m.d');

        $user = User::where('role_id', User::PVC)
            ->where('id', auth()->id())
            ->where('show', true)
            ->withSum(['pvcs' => function($q) use ($start, $end){
                $q->whereBetween('created_at', [$start, $end]);
            }], 'salary')
            ->first();

        return view('pvc.bonus', compact('user'));
    }
}
