<?php

use App\MasterMenu;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\SmtpConfigController;


Route::view('/', 'landing-page')->name('landing-page');
Route::get('/tracking', [TrackingController::class, 'search'])
    ->name('tracking.search');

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
    Route::get('workflow-config', 'SystemController@viewWorkflowConfig')->name('workflow-config');
    Route::get('workflow-config/data', 'SystemController@viewWorkflowConfigs')->name('workflow-config.data');
    Route::get('workflow-config/{id}/edit', 'SystemController@viewWorkflowConfig')->name('workflow-config.edit');
    Route::post('workflow-config/save', 'SystemController@saveWorkflowConfig')->name('workflow-config.save');

});

// User
$router->group(['prefix' => 'users',  'as' => 'users.'], function () use ($router){

    Route::post("data", "UserController@data")->name('data');
    Route::post("submit", "UserController@submit")->name('submit');
    Route::post("update-access", "UserController@updateAccess")->name('update-access');
    Route::post("destroy", "UserController@destroy")->name('destroy');
    Route::post("change-password", "UserController@changePassword")->name('change-password');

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

    Route::post("data", "ServiceController@data")->name('data');
    Route::post("submit", "ServiceController@submit")->name('submit');
    Route::post("detail", "ServiceController@detail")->name('detail');
    Route::post("destroy", "ServiceController@destroy")->name('destroy');

});

// Master Dokumen
$router->group(['prefix' => 'master-jenis-dokumen',  'as' => 'master-jenis-dokumen.'], function () use ($router){

    Route::post("data", "DokumenController@data")->name('data');
    Route::post("submit", "DokumenController@submit")->name('submit');
    Route::post("detail", "DokumenController@detail")->name('detail');
    Route::post("destroy", "DokumenController@destroy")->name('destroy');
    Route::get("/file/{id}", 'DokumenController@file')->name('file');

});


// Workflow
$router->group(['prefix' => 'workflow',  'as' => 'workflow.'], function () use ($router){

    Route::post("data-pengajuan", "WorkflowController@dataPengajuan")->name('data-pengajuan');
    Route::post("submit-pengajuan", "WorkflowController@submitPengajuan")->name('submit-pengajuan');
    Route::post("update-status", "WorkflowController@updateStatus")->name('update-status');
    Route::get("/{id}/detail-pengajuan", "WorkflowController@detailPengajuan")->name('detail-pengajuan');
    
    Route::post("data-verifikasi-okh", "WorkflowController@dataVerifikasiOKH")->name('data-verifikasi-okh');
    Route::get("/{id}/proses-verifikasi-okh", "WorkflowController@viewVerifikasiPengajuan")->name('proses-verifikasi-okh');
    Route::post('/verifikasi-okh/{id}/submit', "WorkflowController@submitVerifikasiOKH")->name('verifikasi-okh.submit');

    Route::post("data-review-substansi", "WorkflowController@dataReviewSubstansi")->name('data-review-substansi');
    Route::get("/{id}/proses-review-substansi", "WorkflowController@viewProsesReviewSubstansi")->name('proses-review-substansi');
    Route::post('/review-substansi/{id}/submit', "WorkflowController@submitReviewSubstansi")->name('review-substansi.submit');

    Route::post("data-legal-drafting", "WorkflowController@dataLegalDrafting")->name('data-legal-drafting');
    Route::get("/{id}/proses-legal-drafting", "WorkflowController@viewProsesLegalDrafting")->name('proses-legal-drafting');
    Route::post('/legal-drafting/{id}/submit', "WorkflowController@submitLegalDrafting")->name('legal-drafting.submit');

    Route::post("data-approval-pimpinan", "WorkflowController@dataApprovalPimpinan")->name('data-approval-pimpinan');
    Route::get("/{id}/proses-approval-pimpinan", "WorkflowController@viewProsesApprovalPimpinan")->name('proses-approval-pimpinan');
    Route::post('/approval-pimpinan/{id}/submit', "WorkflowController@submitApprovalPimpinan")->name('approval-pimpinan.submit');

    Route::get('/{id}/dokumen', "WorkflowController@document")->name('document');
    Route::get('/{id}/dokumen/download', "WorkflowController@downloadDocument")->name('document-download');
    Route::get('/{id}/dokumen-verifikasi', "WorkflowController@documentVerifikasi")->name('document-verifikasi');
    Route::get('/{id}/dokumen-verifikasi/download', "WorkflowController@downloadDocumentVerifikasi")->name('document-verifikasi-download');
    Route::get('/{id}/dokumen-review-substansi', "WorkflowController@documentReview")->name('document-review-substansi');
    Route::get('/{id}/dokumen-review-substansi/download', "WorkflowController@downloadDocumentReview")->name('document-review-substansi-download');
    Route::get('/{id}/dokumen-legal-drafting', "WorkflowController@documentLegalDrafting")->name('document-legal-drafting');
    Route::get('/{id}/dokumen-legal-drafting/download', "WorkflowController@downloadDocumentLegalDrafting")->name('document-legal-drafting-download');
    Route::get('/{id}/dokumen-approval-pimpinan', "WorkflowController@documentApproval")->name('document-approval-pimpinan');
    Route::get('/{id}/dokumen-approval-pimpinan/download', "WorkflowController@downloadDocumentApproval")->name('document-approval-pimpinan-download');
    
});

// Menu
$router->group(['prefix' => 'menu',  'as' => 'menu.'], function () use ($router){

    Route::post("data", "MenuController@data")->name('data');
    Route::post("submit", "MenuController@submit")->name('submit');
    Route::post("detail", "MenuController@detail")->name('detail');
    Route::post("destroy", "MenuController@destroy")->name('destroy');

});

Route::group([
    'middleware' => ['auth'],
    'prefix' => 'admin',
], function () {
    Route::get(
        '/smtp',
        [SmtpConfigController::class, 'index']
    )->name('admin.smtp.index');

    Route::post(
        '/smtp/save',
        [SmtpConfigController::class, 'save']
    )->name('admin.smtp.save');

    Route::post(
        '/smtp/test',
        [SmtpConfigController::class, 'test']
    )->name('admin.smtp.test');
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