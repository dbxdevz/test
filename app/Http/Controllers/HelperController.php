<?php

namespace App\Http\Controllers;

use App\Models\Checkout;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HelperController extends Controller
{
    public function index(Request $request)
    {
        $checkouts = Checkout::with('user')
            ->whereDate('created_at', Carbon::today())
            ->orderBy('id', 'desc')
            ->get()
        ;

        $firstSawCount = Checkout::where('saw', 1);
        $secondSawCount = Checkout::where('saw', 2);
        $pvcCount = Checkout::whereDate('created_at', Carbon::today())
            ->sum('pvc_count');


        if ($request->start){
            $start = Carbon::parse(request()->start)->format('y.m.d');

            $pvcCount = Checkout::whereDate('created_at', $start)
                ->sum('pvc_count');

            $checkouts = Checkout::with('user')
                ->whereDate('created_at', date($start))
                ->orderBy('id', 'desc')
                ->get();

            $firstSawCount = $firstSawCount->whereDate('created_at', $start)
                ->where('saw', 1)
                ->sum('saw_count');
            $secondSawCount = $secondSawCount->whereDate('created_at', $start)
                ->where('saw', 2)
                ->sum('pvc_count');

            return view('index', compact('checkouts', 'firstSawCount', 'secondSawCount', 'pvcCount'));
        }

        $firstSawCount = Checkout::where('saw', 1)
            ->whereDate('created_at', Carbon::today())
            ->sum('saw_count');
        $secondSawCount = Checkout::where('saw', 2)
            ->whereDate('created_at', Carbon::today())
            ->sum('saw_count');

        return view('index', compact('checkouts', 'firstSawCount', 'secondSawCount', 'pvcCount'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'saw' => ['required', 'between:0,3'],
            'saw_count' => ['required'],
            'pvc_count' => ['nullable']
        ]);
        $data['pvc_count'] = 1;
        $data['user_id'] = auth()->id();

        Checkout::create($data);

        return back();
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'saw' => ['required', 'between:0,3'],
            'saw_count' => ['required'],
            'pvc_count' => ['nullable']
        ]);

        $checkOut = Checkout::find($id);

        $checkOut->update($data);

        return back();
    }
}
