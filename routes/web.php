<?php

use App\Http\Controllers\Admin\GetSetMoneyController;
use App\Http\Controllers\Admin\LdspController;
use App\Http\Controllers\Admin\MoneyController;
use App\Http\Controllers\Admin\PvcController;
use App\Http\Controllers\Admin\SetMoneyController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HelperController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SalaryController;
use App\Models\GetSallary;
use App\Models\GetSetMoney;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    if (Auth::check()){
        return redirect('dashboard');
    }
    return view('auth.login');
});

Route::get('/dashboard', function () {
    $getSalaries = GetSetMoney::where('user_id', auth()->id())
        ->orderBy('id', 'DESC')
        ->paginate(20);

    return view('dashboard', compact('getSalaries'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'admin'])->prefix('super-admin')->group(function (){
    Route::get('ldsps', [LdspController::class, 'index'])->name('super-admin.ldsp.index');
    Route::post('ldsps', [LdspController::class, 'store'])->name('super-admin.ldsp.store');
    Route::put('ldsps/{id}', [LdspController::class, 'update'])->name('super-admin.ldsp.update');

    Route::get('pvcs', [PvcController::class, 'index'])->name('super-admin.pvc.index');
    Route::post('pvcs', [PvcController::class, 'store'])->name('super-admin.pvc.store');
    Route::put('pvcs/{id}', [PvcController::class, 'update'])->name('super-admin.pvc.update');
    Route::get('pvcs/bonus', [PvcController::class, 'bonus'])->name('super-admin.pvc.bonus');

    Route::get('salaries', [GetSetMoneyController::class, 'index'])->name('super-admin.salary.index');
    Route::post('salaries/set', [GetSetMoneyController::class, 'store'])->name('super-admin.set-salary.store');
    Route::post('salaries/get', [GetSetMoneyController::class, 'store'])->name('super-admin.get-salary.store');
    Route::put('salaries/{id}', [GetSetMoneyController::class, 'update'])->name('super-admin.salary.update');
    Route::delete('salaries/{id}', [GetSetMoneyController::class, 'destroy'])->name('super-admin.salary.destroy');

    Route::get('salaries/show', [AdminController::class, 'salary'])->name('super-admin.salary.show');
    Route::post('salaries/show/{id}', [AdminController::class, 'destroyUser'])->name('super-admin.salary.destroy.user');
    Route::get('salaries/office/', [AdminController::class, 'officeSalary'])->name('super-admin.salary.office.salary');
    Route::post('salaries/office/', [AdminController::class, 'officeSalarySet'])->name('super-admin.salary.office.salary.set');
    Route::put('salaries/office/{user}', [AdminController::class, 'officeSalaryUpdate'])->name('super-admin.salary.office.salary.update');

    Route::get('get-data', [AdminController::class, 'backup']);
});

Route::middleware(['auth', 'pvcRaspil'])->group(function (){
    Route::get('check-out', [HelperController::class, 'index'])->name('check-out.index');
    Route::post('check-out', [HelperController::class, 'store'])->name('check-out.store');
    Route::put('check-out/{id}', [HelperController::class, 'update'])->name('check-out.update');
});

Route::middleware('auth')->group(function () {

    Route::get('/ldsp', [SalaryController::class, 'ldsp'])->name('ldsp.index');
    Route::get('/pvc', [SalaryController::class, 'pvc'])->name('pvc.index');
    Route::get('/pvc/bonus', [SalaryController::class, 'bonus'])->name('pvc.bonus');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


Route::group(['prefix' => 'admin'], function () {
    Voyager::routes();
});
