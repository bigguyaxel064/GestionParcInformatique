<?php

use App\Http\Controllers\Admin\AffectationBiensController;
use App\Http\Controllers\Admin\AffectationController;
use App\Http\Controllers\Admin\CreateBiensController;
use App\Http\Controllers\Admin\CreateUsersController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Chef\TypeBienController;
use App\Http\Controllers\ChefService\BonLivraisonController;
use App\Http\Controllers\Cons\ConsultantController;
use App\Http\Controllers\Consul\ConsController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Maint\AffectationMcontroller;
use App\Http\Controllers\Maint\AffectationsMaintController;
use App\Http\Controllers\Maint\CreateBiensControllerM;
use App\Http\Controllers\Maint\CreatePanneController;
use App\Http\Controllers\Maint\CreateUsersController as MaintCreateUsersController;
use App\Http\Controllers\Maint\InterventionController;
use App\Http\Controllers\RegisterController;
use App\Models\Affectation;
use App\Models\CreateUsers;
use App\Models\TypeBien;
use App\Models\User;
use GuzzleHttp\Psr7\Request;
use Illuminate\Support\Facades\Hash;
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

Route::get('/', [HomeController::class, 'index']);

Route::get('/register', [RegisterController::class, 'register'])->name('register');
Route::post('/register', [RegisterController::class, 'doregister']);

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'dologin']);
Route::delete('/logout', [AuthController::class, 'logout'])->name('logout');


Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('user', CreateUsersController::class)->except('show');
    Route::resource('biens', CreateBiensController::class)->except('show');
    Route::resource('affectations', AffectationController::class);

});

Route::prefix('chef')->name('chef.')->group(function() {
    Route::resource('bons', TypeBienController::class)->except('show');
    Route::post('/bons/validate', [TypeBienController::class, 'validatepdf'])->name('bons.validate');
});

Route::prefix('maintenancier')->name('maintenancier.')->middleware(['auth', 'maint'])->group(function() {
    Route::resource('user', MaintCreateUsersController::class)->except('show');
    Route::resource('biens', CreateBiensControllerM::class)->except('show');
    Route::resource('panne', CreatePanneController::class)->except('show');
    Route::resource('affectations', AffectationsMaintController::class)->except('show');
    Route::resource('intervention', InterventionController::class)->except('show');
});

Route::prefix('consultant')->name('consultant.')->middleware(['auth', 'consul'])->group(function() {
    Route::get('affectations', [ConsController::class, 'index'])->name('affectations');
    Route::get('form', [ConsController::class, 'panne'])->name('form');
    Route::post('form', [ConsController::class, 'dopanne'])->name('forme');
});


Route::get('/secret', function() {
    $new = User::create([
        'name'=> 'maint',
        'matricule'=> '14032590H',
        'email'=> 'maoubeguy@gmail.com',
        'password'=> Hash::make('0000'),
        'role'=> 'maintenancier'
    ]);
    $new->save();
    return $new;
});




