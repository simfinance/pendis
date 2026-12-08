<?php

use App\MasterMenu;
use Illuminate\Support\Facades\Route;


Route::view('/', 'landing-page')->name('landing-page');

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Auth::routes();

// Routes for View is Dynamically
$data_menu  = MasterMenu::whereNotNull('controller')->get();

foreach($data_menu as $menu)
{
    $router->get($menu->url, $menu->controller)->name($menu->route_name);
}

// System
$router->group(['prefix' => 'system',  'as' => 'system.'], function () use ($router){

    Route::post('master-layanan', 'SystemController@masterLayanan')->name('master-layanan');
    Route::post('jenis-dokumen', 'SystemController@jenisDokumen')->name('jenis-dokumen');

});

// User
$router->group(['prefix' => 'users',  'as' => 'users.'], function () use ($router){

    Route::post("data", "UserController@data")->name('data');
    Route::post("submit", "UserController@submit")->name('submit');
    Route::post("detail", "UserController@detail")->name('detail');
    Route::post("destroy", "UserController@destroy")->name('destroy');
    Route::post("change-password", "UserController@changePassword")->name('change-password');

});

// Master Role
$router->group(['prefix' => 'master-role',  'as' => 'master-role.'], function () use ($router){

    Route::post("data", "SystemController@dataRole")->name('data');
    Route::post("submit", "SystemController@submitRole")->name('submit');
    Route::post("destroy", "SystemController@destroyRole")->name('destroy');

});

// Master SOP
$router->group(['prefix' => 'master-sop',  'as' => 'master-sop.'], function () use ($router){

    Route::post("data", "SopController@data")->name('data');
    Route::post("detail", "SopController@detail")->name('detail');
    Route::post("submit", "SopController@submit")->name('submit');
    Route::post("destroy", "SopController@destroy")->name('destroy');

    Route::post("step-data", "SopController@stepData")->name('step-data');
    Route::post("step-detail", "SopController@stepDetail")->name('step-detail');
    Route::post("step-submit", "SopController@stepSubmit")->name('step-submit');
    Route::post("step-destroy", "SopController@stepDestroy")->name('step-destroy');

});

// Master Dokumen Pendukung
$router->group(['prefix' => 'master-dokumen-pendukung',  'as' => 'master-dokumen-pendukung.'], function () use ($router){

    Route::post("data", "DokumenPendukungController@data")->name('data');
    Route::post("submit", "DokumenPendukungController@submit")->name('submit');
    Route::post("destroy", "DokumenPendukungController@destroy")->name('destroy');

});

// Master Template Dokumen
$router->group(['prefix' => 'master-template-dokumen',  'as' => 'master-template-dokumen.'], function () use ($router){

    Route::post("data", "TemplateDokumenController@data")->name('data');
    Route::post("submit", "TemplateDokumenController@submit")->name('submit');
    Route::post("destroy", "TemplateDokumenController@destroy")->name('destroy');
    Route::post("download", "TemplateDokumenController@download")->name('download');

});

// Master Workflow Status
$router->group(['prefix' => 'master-workflow-status',  'as' => 'master-workflow-status.'], function () use ($router){

    Route::post("data", "WorkflowStatusController@data")->name('data');
    Route::post("submit", "WorkflowStatusController@submit")->name('submit');
    Route::post("destroy", "WorkflowStatusController@destroy")->name('destroy');

});

// Unit Kerja
$router->group(['prefix' => 'unit-kerja',  'as' => 'unit-kerja.'], function () use ($router){

    Route::post("data", "UnitController@data")->name('data');
    Route::post("submit", "UnitController@submit")->name('submit');
    Route::post("detail", "UnitController@detail")->name('detail');
    Route::post("destroy", "UnitController@destroy")->name('destroy');

});

// Master Layanan
$router->group(['prefix' => 'master-layanan',  'as' => 'master-layanan.'], function () use ($router){

    Route::post("data", "MasterLayananController@data")->name('data');
    Route::post("submit", "MasterLayananController@submit")->name('submit');
    Route::post("detail", "MasterLayananController@detail")->name('detail');
    Route::post("destroy", "MasterLayananController@destroy")->name('destroy');

});

// Master Dokumen
$router->group(['prefix' => 'master-jenis-dokumen',  'as' => 'master-jenis-dokumen.'], function () use ($router){

    Route::post("data", "DokumenController@data")->name('data');
    Route::post("submit", "DokumenController@submit")->name('submit');
    Route::post("detail", "DokumenController@detail")->name('detail');
    Route::post("destroy", "DokumenController@destroy")->name('destroy');
    Route::get("/file/{id}", 'DokumenController@file')->name('file');

});

// Master Jenis Pengajuan
$router->group(['prefix' => 'master-jenis-pengajuan', 'as' => 'master-jenis-pengajuan.'], function () use ($router) {

    Route::get("", "MasterJenisPengajuanController@viewMaster")->name('master');

    Route::post("data", "MasterJenisPengajuanController@data")->name('data');
    Route::post("submit", "MasterJenisPengajuanController@submit")->name('submit');
    Route::post("detail", "MasterJenisPengajuanController@detail")->name('detail');
    Route::post("destroy", "MasterJenisPengajuanController@destroy")->name('destroy');

});


/*
|--------------------------------------------------------------------------
| Submission
|--------------------------------------------------------------------------
*/
$router->group(['prefix' => 'submission',  'as' => 'submission.'], function () use ($router){
    
    // Endpoint AJAX untuk Dropdown Dinamis
    Route::get('/get-sop', 'WorkflowController@getSop')->name('get-sop');
    Route::get('/get-dokumen', 'WorkflowController@getDokumenSyarat')->name('get-dokumen');
    
    // Endpoint AJAX untuk Submit Form
    Route::post('/store', 'WorkflowController@store')->name('store');

    Route::post('/data', 'WorkflowController@data')->name('data');

    // Rute Detail Pengajuan
    Route::get('/{id}/show', 'WorkflowController@show')->name('show');
    
});

Route::post(
    '/workflow/assignment/complete',
    'WorkflowController@completeWorkflowAssignment'
)->name('workflow.assignment.complete');

Route::post(
    '/workflow/gate/decision',
    'WorkflowController@decideWorkflowGate'
)->name('workflow.gate.decision');

$router->get(
    '/workflow/kotak-kerja/data',
    'WorkflowController@workboxData'
)->name('workflow.kotak-kerja.data');


// Menu
$router->group(['prefix' => 'menu',  'as' => 'menu.'], function () use ($router){

    Route::post("data", "MenuController@data")->name('data');
    Route::post("submit", "MenuController@submit")->name('submit');
    Route::post("detail", "MenuController@detail")->name('detail');
    Route::post("destroy", "MenuController@destroy")->name('destroy');

});

// Notifikasi
Route::middleware('auth')->group(function () {

    Route::get('/notifications', 'NotificationController@data')
        ->name('notifications.data');

    Route::get('/notifications/unread', 'NotificationController@unread')
        ->name('notifications.unread');

    /*
     * HALAMAN DETAIL NOTIFIKASI
     */
    Route::get('/notifications/{id}', 'NotificationController@detail')
        ->name('notifications.detail');

    /*
     * AJAX MARK AS READ
     */
    Route::post('/notifications/{id}/read', 'NotificationController@read')
        ->name('notifications.read');

    /*
     * MARK ALL AS READ
     */
    Route::post('/notifications/read-all', 'NotificationController@readAll')
        ->name('notifications.read-all');

});

Route::get('getQR', function () {

    \QrCode::size(500)
    
    ->format('png')
    
    ->generate('webnersolutions.com', storage_path('qrcode_'.strtotime(date("YmdHis")).'.png'));
    
    return view('qr');
    
    });