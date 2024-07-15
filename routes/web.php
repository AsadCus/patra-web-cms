<?php

// use App\Models\HistoryCall;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CallController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\SourceController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ManagerController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\TicketCallController;
use App\Http\Controllers\TicketOmniController;
use App\Http\Controllers\CallHistoryController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProcessOwnerController;
use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\FrequentlyAskedQuestionsController;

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

Route::get('/', function () { return redirect()->route('admin.login'); });
Route::get('/show-email-using-email/{id}', [TicketController::class, 'showTicketUsingEmail'])->name('show-email-using-email');

// Route::get('/getFromNumber', function () {
//     $fromNumber = HistoryCall::where('call_type_text', 'Ringing')->first();
//     return response()->json($fromNumber);
// })->name('getFromNumber');

Route::get('/get/dashboard/call', function () {
    $response = Http::get(env('APP_URL_LOCAL_PATRA').'/api/v2/dashboard');
    return $response->json();
})->name('get.dashboard.call');

Route::get('/dropping-call/{ext}', function ($ext) {
    $phoneNumber = User::where('extension', $ext)->first();
    if ($phoneNumber) {
        $phoneNumber->update([
            'busy' => 0,
        ]);
    }
    $response = Http::get(env("APP_PATRA_3CX").'/drop/'.$ext);
    // dd(env("APP_PATRA_3CX").'/drop/'.$ext);
    return $response->json();
})->name('dropping-call');

Route::get('/pause/{ext}', function ($ext) {
    $response = Http::get(env("APP_PATRA_3CX").'/park/'.$ext.'/');
    // dd(env("APP_PATRA_3CX").'/drop/'.$ext);
    return $response->json('true');
})->name('pause');

Route::get('/unpause/{ext}', function ($ext) {
    $response = Http::get(env("APP_PATRA_3CX").'/unpark/'.$ext.'/');
    // dd(env("APP_PATRA_3CX").'/drop/'.$ext);
    return $response->json('true');
})->name('unpause');

Route::prefix('admin')->name('admin.')->group(function(){
    Route::middleware(['web', 'disableBackButton'])->group(function(){
        Route::middleware(['loggedIn'])->group(function(){
            Route::get('/login', [AuthenticationController::class, 'login'])->name('login');
            Route::post('/post-login', [AuthenticationController::class, 'postLogin'])->name('post-login');
        });

        Route::get('/logout', [AuthenticationController::class, 'logout'])->name('logout');
    });

    Route::middleware(['auth:web', 'disableBackButton'])->group(function(){
        Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
        Route::get('/omni', function () { return view('admin.pages.omni'); })->name('omni');
        Route::resource('/role', RoleController::class);
        Route::resource('/vehicle', VehicleController::class);
        Route::get('/driver/verification', [DriverController::class, 'driverVerification'])->name('driver.verification');
        Route::get('/driver/post-verification/{id}', [DriverController::class, 'driverPostVerification'])->name('driver.post-verification');
        Route::resource('/driver', DriverController::class);
        Route::resource('/category', CategoryController::class);
        Route::resource('/source', SourceController::class);
        Route::resource('/faq', FrequentlyAskedQuestionsController::class);
        Route::get('/ticket/delete-file/{id}', [TicketController::class, 'deteleFile'])->name('ticket.delete-file');
        Route::post('/ticket/save-draft', [TicketController::class, 'saveDraft'])->name('ticket.save-draft');
        Route::get('/ticket/open', [TicketController::class, 'open'])->name('ticket.open');
        Route::get('/ticket/forwarding', [TicketController::class, 'forwarding'])->name('ticket.forwarding');

        Route::get('/ticket/contact/{phone_number}', [CallController::class, 'contact'])->name('ticket.contact');
        Route::get('/call/cekCallBack/{phone_number}', [CallController::class, 'callbackChecking']);

        Route::post('/ticket/post-process/{id}', [TicketController::class, 'postProcess'])->name('ticket.post-process');
        Route::post('/ticket/post-forwarding/{id}', [TicketController::class, 'postForwarding'])->name('ticket.post-forwarding');
        Route::post('/ticket/post-assign-to/{id}', [TicketController::class, 'postAssignTo'])->name('ticket.post-assign-to');
        Route::post('/ticket/post-done/{id}', [TicketController::class, 'postDone'])->name('ticket.post-done');
        Route::post('/ticket/post-reopen/{id}', [TicketController::class, 'postReopen'])->name('ticket.post-reopen');
        Route::post('/ticket/post-closed/{id}', [TicketController::class, 'postClosed'])->name('ticket.post-closed');

        Route::post('/status', [StatusController::class, 'status'])->name('status');
        Route::post('/call/make', [CallController::class, 'make'])->name('call.make');
        Route::post('/call/hangup', [CallController::class, 'hangup'])->name('call.hangup');
        Route::post('/call/history/add-new-contact', [CallHistoryController::class, 'addNewContact'])->name('call.history.add-new-contact');
        Route::put('/call/history/edit-contact/{id}', [CallHistoryController::class, 'editContact'])->name('call.history.edit-contact');
        Route::get('/call/outbound', [CallHistoryController::class, 'outbound'])->name('call.outbound');
        Route::get('/call/answered', [CallHistoryController::class, 'answered'])->name('call.answered');
        Route::get('/keren', [CallController::class, 'keren'])->name('keren');
        Route::get('/call/agent-busy', [CallHistoryController::class, 'agentBusy'])->name('call.agent-busy');
        Route::get('/call/abandoned', [CallHistoryController::class, 'abandoned'])->name('call.abandoned');
        Route::get('/call/callback', [CallHistoryController::class, 'callback'])->name('call.callback');

        Route::get('/call/history/history', [CallHistoryController::class, 'history'])->name('call.history.history');
        Route::get('/call/history/history-without-action', [CallHistoryController::class, 'historyWithoutAction'])->name('call.history.history-without-action');
        Route::get('/call/count/total', [CallController::class, 'total'])->name('call.count.total');
        Route::get('/call/count/callback', [CallController::class, 'callback'])->name('call.count.callback');
        Route::get('/call/count/abandoned', [CallController::class, 'abandoned'])->name('call.count.abandoned');
        Route::get('/call/count/outbound', [CallController::class, 'outbound'])->name('call.count.outbound');
        Route::get('/call/count/answered', [CallController::class, 'answered'])->name('call.count.answered');
        Route::get('/call/count/agent-busy', [CallController::class, 'agentBusy'])->name('call.count.agent-busy');
        Route::get('/call/contact/name', [CallController::class, 'getContactName'])->name('call.contact.name');

        Route::get('/ticket/process', [TicketController::class, 'process'])->name('ticket.process');
        Route::get('/ticket/done', [TicketController::class, 'done'])->name('ticket.done');
        Route::get('/ticket/closed', [TicketController::class, 'closed'])->name('ticket.closed');
        Route::get('/ticket/reopen', [TicketController::class, 'reopen'])->name('ticket.reopen');
        Route::post('/ticket/post-message/{id}', [TicketController::class, 'postMessage'])->name('ticket.post-message');
        Route::get('/get-subcategories/{category_id}', [TicketController::class, 'getSubcategories'])->name('get-subcategories');
        Route::get('/get-user-by-email', [TicketController::class, 'getUserByEmail']);
        Route::get('/get-user-emails', [TicketController::class, 'getUserEmails']);
        Route::get('/get-user-by-phone-number', [TicketController::class, 'getUserByPhoneNumber']);
        Route::get('/get-user-phone-numbers', [TicketController::class, 'getUserPhoneNumbers']);
        Route::get('/get-user-by-driver-code', [TicketController::class, 'getUserByDriverCode']);
        Route::get('/follow-up-by-phone-number', [TicketController::class, 'followUpByPhoneNumber']);

        Route::get('/notification', [NotificationController::class, 'notification']);

        Route::get('/contact/get-contact', [CallController::class, 'getContact']);

        Route::get('/operator/history', [OperatorController::class, 'history'])->name('operator.history');
        Route::get('/operator/history/search', [OperatorController::class, 'search'])->name('operator.search');

        Route::get('/call/history', [CallHistoryController::class, 'index'])->name('call.history.index');
        Route::get('/call/history/search', [CallHistoryController::class, 'search'])->name('call.history.search');
        Route::get('/call', [CallController::class, 'index'])->name('call.index');
        Route::get('/ticket/call/', [TicketCallController::class, 'index'])->name('ticket.call.index');
        Route::get('/ticket/omni/', [TicketOmniController::class, 'index'])->name('ticket.omni.index');

        Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
        Route::resource('/permission', PermissionController::class);

        Route::resource('/ticket', TicketController::class);

        Route::resource('/admin', AdminController::class);
        Route::resource('/operator', OperatorController::class);
        Route::resource('/division', DivisionController::class);
        Route::resource('/process-owner', ProcessOwnerController::class);
        Route::resource('/manager', ManagerController::class);
        Route::get('/get-cities', [LocationController::class, 'getCities']);
        Route::get('/get-districts', [LocationController::class, 'getDistricts']);
        Route::get('/get-subdistricts', [LocationController::class, 'getSubdistricts']);

        Route::get('/chat', [CustomerController::class, 'chat'])->name('chat');
        Route::get('/get-customers', [CustomerController::class, 'getCustomers'])->name('get-customers');
        Route::get('/get-message/{customerId}', [CustomerController::class, 'getMessage'])->name('get-message');
        Route::get('/get-customer/{customerId}', [CustomerController::class, 'getCustomer'])->name('get-customer');
        Route::post('/post-message/{customerId}', [CustomerController::class, 'postMessage'])->name('post-message');
        Route::get('/put-read-at/{customerId}', [CustomerController::class, 'putReadAt'])->name('put-read-at');
        Route::get('/put-status/{customerId}', [CustomerController::class, 'putStatus'])->name('put-status');

        Route::get('/unread-messages-count', [CustomerController::class, 'unreadMessagesCount'])->name('unread.messages.count');
    });
});
