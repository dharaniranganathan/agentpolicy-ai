<?php

use App\Http\Controllers\BusinessSuiteController;
use App\Http\Controllers\CustomerOperationsController;
use App\Http\Controllers\CustomerPortalController;
use App\Http\Middleware\EnsureCustomerPortal;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerDocumentController;
use App\Http\Controllers\AccountingController;
use App\Http\Controllers\CommissionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FollowUpController;
use App\Http\Controllers\InsurerController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\InsuranceAssistantController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PolicyController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PolicyAiController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\VoiceCaptureController;
use App\Http\Controllers\ProductController;
use App\Http\Middleware\EnsureAgency;
use App\Http\Middleware\EnsureRolePermission;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : redirect()->route('login'));
Route::middleware('guest')->group(function () {
    Route::get('/login',[AuthController::class,'showLogin'])->name('login');
    Route::post('/login',[AuthController::class,'login'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/register',[AuthController::class,'showRegister'])->name('register');
    Route::post('/register',[AuthController::class,'register'])->middleware('throttle:5,1')->name('register.store');
});
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth')->name('logout');

Route::prefix('portal')->name('portal.')->group(function () {
    Route::get('/login',[CustomerPortalController::class,'loginForm'])->name('login');
    Route::post('/login',[CustomerPortalController::class,'login'])->middleware('throttle:5,1')->name('login.store');
    Route::middleware(EnsureCustomerPortal::class)->group(function () {
        Route::get('/',[CustomerPortalController::class,'home'])->name('home');
        Route::post('/requests',[CustomerPortalController::class,'requestService'])->middleware('throttle:5,1')->name('requests.store');
        Route::post('/password',[CustomerPortalController::class,'changePassword'])->middleware('throttle:5,1')->name('password.change');
        Route::get('/documents/{document}',[CustomerPortalController::class,'document'])->name('documents.download');
        Route::post('/logout',[CustomerPortalController::class,'logout'])->name('logout');
    });
});

Route::middleware(['auth',EnsureAgency::class,EnsureRolePermission::class])->group(function () {
    Route::get('/dashboard',DashboardController::class)->name('dashboard');
    Route::get('/claims',[BusinessSuiteController::class,'claims'])->name('claims.index');
    Route::post('/claims',[BusinessSuiteController::class,'claimStore'])->name('claims.store');
    Route::put('/claims/{id}',[BusinessSuiteController::class,'claimUpdate'])->name('claims.update');
    Route::get('/leads',[BusinessSuiteController::class,'leads'])->name('leads.index');
    Route::post('/leads',[BusinessSuiteController::class,'leadStore'])->name('leads.store');
    Route::put('/leads/{id}',[BusinessSuiteController::class,'leadUpdate'])->name('leads.update');
    Route::post('/leads/{id}/convert',[BusinessSuiteController::class,'leadConvert'])->name('leads.convert');
    Route::get('/messages',[BusinessSuiteController::class,'messages'])->name('messages.index');
    Route::post('/messages',[BusinessSuiteController::class,'messageStore'])->middleware('throttle:10,1')->name('messages.store');
    Route::get('/commission-payouts',[BusinessSuiteController::class,'payouts'])->name('commission-payouts.index');
    Route::post('/commission-payouts',[BusinessSuiteController::class,'payoutStore'])->name('commission-payouts.store');
    Route::get('/insights',[BusinessSuiteController::class,'insights'])->name('insights.index');
    Route::post('/insights/ai-summary',[CustomerOperationsController::class,'aiSummary'])->middleware('throttle:5,1')->name('insights.ai-summary');
    Route::get('/service-requests',[CustomerOperationsController::class,'serviceRequests'])->name('service-requests.index');
    Route::put('/service-requests/{id}',[CustomerOperationsController::class,'updateServiceRequest'])->name('service-requests.update');
    Route::post('/customers/{customer}/portal-account',[BusinessSuiteController::class,'portalAccount'])->name('customers.portal-account');
    Route::get('/team',[TeamController::class,'index'])->name('team.index');
    Route::post('/team',[TeamController::class,'store'])->name('team.store');
    Route::put('/team/{member}',[TeamController::class,'update'])->name('team.update');
    Route::get('/assistant',[InsuranceAssistantController::class,'index'])->name('assistant.index');
    Route::get('/voice-notes',[VoiceCaptureController::class,'index'])->name('voice-notes.index');
    Route::post('/voice-notes',[VoiceCaptureController::class,'store'])->middleware('throttle:20,1')->name('voice-notes.store');
    Route::post('/assistant',[InsuranceAssistantController::class,'ask'])->middleware('throttle:10,1')->name('assistant.ask');
    Route::get('/notifications',[NotificationController::class,'index'])->name('notifications.index');
    Route::post('/notifications/read-all',[NotificationController::class,'markAllRead'])->name('notifications.read-all');
    Route::post('/notifications/{notification}/read',[NotificationController::class,'markRead'])->name('notifications.read');
    Route::get('/master-data',[MasterDataController::class,'index'])->name('master-data.index');
    Route::post('/master-data/import',[MasterDataController::class,'import'])->middleware('throttle:10,1')->name('master-data.import');
    Route::get('/master-data/export/{type}',[MasterDataController::class,'export'])->name('master-data.export');
    Route::get('/payments',[PaymentController::class,'index'])->name('payments.index');
    Route::get('/commissions',[CommissionController::class,'index'])->name('commissions.index');
    Route::get('/accounting',[AccountingController::class,'index'])->name('accounting.index');
    Route::post('/accounting',[AccountingController::class,'store'])->name('accounting.store');
    Route::post('/commissions/rules',[CommissionController::class,'storeRule'])->name('commissions.rules.store');
    Route::post('/commissions/generate',[CommissionController::class,'generate'])->name('commissions.generate');
    Route::post('/commissions/{entry}/received',[CommissionController::class,'recordReceived'])->name('commissions.received');
    Route::post('/payments',[PaymentController::class,'store'])->name('payments.store');
    Route::post('/payments/{payment}/mark-paid',[PaymentController::class,'markPaid'])->name('payments.mark-paid');

    Route::get('/customers/{customer}/avatar',[CustomerController::class,'avatar'])->name('customers.avatar');
    Route::post('/customers/{customer}/documents',[CustomerDocumentController::class,'store'])->name('customers.documents.store');
    Route::get('/customers/{customer}/documents/{document}/download',[CustomerDocumentController::class,'download'])->name('customers.documents.download');
    Route::post('/customers/{customer}/documents/{document}/extract',[CustomerDocumentController::class,'extract'])->middleware('throttle:5,1')->name('customers.documents.extract');
    Route::delete('/customers/{customer}/documents/{document}',[CustomerDocumentController::class,'destroy'])->name('customers.documents.destroy');
    Route::resource('customers',CustomerController::class)->except(['show']);
    Route::get('/customers/{customer}',[CustomerController::class,'show'])->name('customers.show');
    Route::resource('insurers',InsurerController::class)->except(['show']);
    Route::resource('products',ProductController::class)->except(['show']);
    Route::post('/policies/{policy}/ai-summary',[PolicyAiController::class,'summarize'])->name('policies.ai-summary');
    Route::resource('policies',PolicyController::class)->except(['show']);
    Route::post('/followups/{followup}/complete',[FollowUpController::class,'complete'])->name('followups.complete');
    Route::resource('followups',FollowUpController::class)->except(['show']);
    Route::post('/locale/{locale}', function (string $locale) {
        abort_unless(in_array($locale,['en','ta'],true),404);
        auth()->user()->update(['locale'=>$locale]);
        session(['locale'=>$locale]);
        return back();
    })->name('locale.update');
});
