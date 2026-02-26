<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Livewire\User\Proposal\Builder;
use App\Http\Controllers\PageController;
use App\Http\Controllers\YoutubeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Auth\VerificationController;

// Livewire

use Illuminate\Foundation\Auth\EmailVerificationRequest;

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
// use Illuminate\Support\Facades\Artisan;


Route::get('/', function () {
    return redirect()->route('login');
});
Auth::routes(['register' => true, 'verify' => true]);

// ---- Frontend Pages
Route::get('/', [App\Http\Controllers\Frontend\HomeController::class, 'index'])->name('home');
Route::get('/free-booking', [App\Http\Controllers\Frontend\HomeController::class, 'freeConsultation'])->name('free_consultation');
Route::get('/how-it-works', [App\Http\Controllers\Frontend\WorkController::class, 'index'])->name('work');
Route::get('/work-details/{slug}', [App\Http\Controllers\Frontend\WorkController::class, 'details'])->name('work.details');
Route::get('/home-feature-work-details/{slug}', [App\Http\Controllers\Frontend\WorkController::class, 'homeDetails'])->name('home.work.details');
Route::get('/templates', [App\Http\Controllers\Frontend\TemplateController::class, 'index'])->name('templates');
Route::get('/resource', [App\Http\Controllers\Frontend\ResourceController::class, 'index'])->name('resource');
// Route::get('/resource-details/{slug}', [App\Http\Controllers\Frontend\ResourceController::class, 'details'])->name('resource.details');

Route::get('/resource-details/{id}', [App\Http\Controllers\Frontend\ResourceController::class, 'getResource'])->name('resource.get');
Route::get('/resources/{slug}', [App\Http\Controllers\Frontend\ResourceController::class, 'details'])->name('resource.details');

Route::get('/pricing', [App\Http\Controllers\Frontend\PlanPriceController::class, 'index'])->name('pricing');
Route::get('/pricing/get', [App\Http\Controllers\Frontend\PlanPriceController::class, 'getPricing'])->name('pricing.get');
Route::get('/blog/{slug?}', [App\Http\Controllers\Frontend\BlogController::class, 'index'])->name('blog');

Route::post('/plan-request', [App\Http\Controllers\Frontend\PlanPriceController::class, 'store'])->name('plan-request.store');

Route::get('/blog-details/{slug}', [App\Http\Controllers\Frontend\BlogController::class, 'details'])->name('blog.details');

Route::post('/comments/store/{blogId}', [App\Http\Controllers\Frontend\CommentController::class, 'store'])->name('comments.store');

//search
Route::get('/blog-search', [App\Http\Controllers\Frontend\BlogController::class, 'search'])->name('blog.search');

Route::get('/contact', [App\Http\Controllers\Frontend\ContactController::class, 'index'])->name('contact');
Route::post('/contact/store', [App\Http\Controllers\Frontend\ContactController::class, 'store'])->name('contact.store');

Route::get('/search', [App\Http\Controllers\Frontend\SearchController::class, 'index'])->name('search');
Route::post('/search/get', [App\Http\Controllers\Frontend\SearchController::class, 'getSearch'])->name('get.search');
Route::get('/author/{uid}', [App\Http\Controllers\Frontend\HomeController::class, 'author'])->name('author.user');
Route::get('/terms-and-conditions', [App\Http\Controllers\Frontend\HomeController::class, 'terms'])->name('terms');
Route::get('/privacy-and-policy', [App\Http\Controllers\Frontend\HomeController::class, 'policy'])->name('policy');


Route::post('/youtube/data', [YoutubeController::class, 'data'])->name('youtube.data');
Route::post('/youtube/player', [YoutubeController::class, 'playerData'])->name('youtube.player.data');
Route::post('/youtube/playlist/data', [YoutubeController::class, 'playlistData'])->name('youtube.playlist.data');
Route::post('/content/like', [YoutubeController::class, 'contentLike'])->name('content.like');

//newsletter
Route::post('/newsletter', [App\Http\Controllers\Frontend\HomeController::class, 'subscribe'])->name('newsletter.subscribe');
//demo request
Route::post('/demo-request', [App\Http\Controllers\Frontend\HomeController::class, 'demoRequest'])->name('demo.request');

Route::get('/proposal/{slug}/{token?}', [App\Http\Controllers\User\AccessProposalController::class, 'checkAccess'])
    ->name('proposal.access');
// Route::get('/proposal/access/{slug}', [App\Http\Controllers\User\AccessProposalController::class, 'checkAccess'])->name('proposal.access');
Route::get('/email/track/{proposalId}', [App\Http\Controllers\User\AccessProposalController::class, 'markEmailOpened'])->name('email.track');
// User

// User
Route::middleware('auth')->prefix('users')->name('users.')->group(function () {
    Route::get('/', [App\Http\Controllers\User\UserController::class, 'index'])->name('index');
    Route::post('/request/vodcast', [App\Http\Controllers\User\UserController::class, 'requestVodcast'])->name('request.vodcast');

    // ------------- Client Routes
    Route::get('/clients', [App\Http\Controllers\User\ClientController::class, 'index'])->name('clients');
    Route::get('/clients/get', [App\Http\Controllers\User\ClientController::class, 'getClients'])->name('clients.get');
    Route::get('/clients/get-users', [App\Http\Controllers\User\ClientController::class, 'getUsers'])->name('clients.get-users');
    Route::post('/client/create', [App\Http\Controllers\User\ClientController::class, 'create'])->name('client.create');
    Route::get('/client/get', [App\Http\Controllers\User\ClientController::class, 'getClient'])->name('client.get');
    Route::post('/client/re-send', [App\Http\Controllers\User\ClientController::class, 'reSendVerification'])->name('client.re-send');
    Route::post('/client/update', [App\Http\Controllers\User\ClientController::class, 'updateClient'])->name('client.update');
    Route::post('/client/delete', [App\Http\Controllers\User\ClientController::class, 'deleteClient'])->name('client.delete');

    // ------------- Purchase and billing Routes
    Route::post('/purchase', [App\Http\Controllers\User\PaymentController::class, 'purchase'])->name('purchase');
    Route::get('/payment/success', [App\Http\Controllers\User\PaymentController::class, 'success'])->name('payment.success');
    Route::get('/payment/cancel', [App\Http\Controllers\User\PaymentController::class, 'cancel'])->name('payment.cancel');
    Route::get('/billing', [App\Http\Controllers\User\BillingController::class, 'index'])->name('billing.index');
    Route::get('/bills', [App\Http\Controllers\User\BillingController::class, 'getOrders'])->name('bills.get');

    // ------------- Team Routes
    Route::get('/teams', [App\Http\Controllers\User\TeamController::class, 'index'])->name('teams');
    Route::get('/teams/get', [App\Http\Controllers\User\TeamController::class, 'getTeams'])->name('teams.get');
    Route::get('/teams/get-users', [App\Http\Controllers\User\TeamController::class, 'getUsers'])->name('teams.get-users');
    Route::post('/team/create', [App\Http\Controllers\User\TeamController::class, 'create'])->name('team.create');
    Route::get('/team/get', [App\Http\Controllers\User\TeamController::class, 'getTeam'])->name('team.get');
    Route::post('/team/update', [App\Http\Controllers\User\TeamController::class, 'updateTeam'])->name('team.update');
    Route::post('/team/delete', [App\Http\Controllers\User\TeamController::class, 'deleteTeam'])->name('team.delete');

    // ------------- Registration Request
    Route::get('/registration/requests', [App\Http\Controllers\User\RegistrationRequestController::class, 'index'])->name('registration.requests');
    Route::get('/registration/requests/get', [App\Http\Controllers\User\RegistrationRequestController::class, 'getRequest'])->name('registration.requests.get');
    // Route::get('/teams/get-users', [App\Http\Controllers\User\TeamController::class, 'getUsers'])->name('teams.get-users');
    Route::post('/registration/request/create', [App\Http\Controllers\User\RegistrationRequestController::class, 'create'])->name('registration.request.create');
    // Route::get('/team/get', [App\Http\Controllers\User\TeamController::class, 'getTeam'])->name('team.get');
    // Route::post('/team/update', [App\Http\Controllers\User\TeamController::class, 'updateTeam'])->name('team.update');
    // Route::post('/team/delete', [App\Http\Controllers\User\TeamController::class, 'deleteTeam'])->name('team.delete');

    Route::get('/teams/request', [App\Http\Controllers\User\TeamRequestController::class, 'index'])->name('teams.request');
    Route::get('/teams/request/get', [App\Http\Controllers\User\TeamRequestController::class, 'getTeamRequest'])->name('teams.request.get');
    Route::post('/teams/request/approved', [App\Http\Controllers\User\TeamRequestController::class, 'approvedTeamRequest'])->name('team.request.approved');
    Route::post('/teams/request/decline', [App\Http\Controllers\User\TeamRequestController::class, 'declineTeamRequest'])->name('team.request.decline');

    // ------------- Proposal Routes
    Route::get('/proposals/inbox', [App\Http\Controllers\User\ProposalController::class, 'index'])->name('proposals.inbox');
    Route::get('/proposals/send', [App\Http\Controllers\User\ProposalController::class, 'index'])->name('proposals.send');
    Route::get('/proposals/signed', [App\Http\Controllers\User\ProposalController::class, 'index'])->name('proposals.signed');
    Route::get('/proposals/review', [App\Http\Controllers\User\ProposalController::class, 'index'])->name('proposals.review');
    Route::get('/proposals/witness', [App\Http\Controllers\User\ProposalController::class, 'index'])->name('proposals.witness');

    Route::get('/proposals/get/{type}', [App\Http\Controllers\User\ProposalController::class, 'getData'])->name('proposals.get');
    Route::get('/section/get', [App\Http\Controllers\User\ProposalController::class, 'getSection'])->name('section.get');
    Route::post('/section/add', [App\Http\Controllers\User\ProposalController::class, 'addSection'])->name('section.add');
    Route::post('/section/comment/add', [App\Http\Controllers\User\ProposalController::class, 'addSectionComment'])->name('section.comment.add');
    Route::post('/section/comment/update', [App\Http\Controllers\User\ProposalController::class, 'updateSectionComment'])->name('section.comment.update');
    Route::post('/section/update', [App\Http\Controllers\User\ProposalController::class, 'updateSection'])->name('section.update');
    Route::post('/section/delete', [App\Http\Controllers\User\ProposalController::class, 'deleteSection'])->name('section.delete');
    Route::post('/signature/get', [App\Http\Controllers\User\ProposalController::class, 'getSignature'])->name('signature.get');
    Route::post('/signature/save', [App\Http\Controllers\User\ProposalController::class, 'saveSignature'])->name('signature.save');
    Route::post('/proposal/create', [App\Http\Controllers\User\ProposalController::class, 'create'])->name('proposal.create');
    Route::post('/proposal/change/client', [App\Http\Controllers\User\ProposalController::class, 'changeClient'])->name('proposal.change.client');
    Route::get('/proposal/show/{slug}', [App\Http\Controllers\User\ProposalController::class, 'showProposal'])->name('proposal.show');
    Route::get('/proposal/load/{slug}', [App\Http\Controllers\User\ProposalController::class, 'loadData'])->name('proposal.load');
    Route::post('/proposal/update', [App\Http\Controllers\User\ProposalController::class, 'updateData'])->name('proposal.update');
    Route::post('/proposal/delete', [App\Http\Controllers\User\ProposalController::class, 'deleteData'])->name('proposal.delete');
    Route::post('/proposal/send', [App\Http\Controllers\User\ProposalController::class, 'sendProposal'])->name('proposal.send');
    Route::post('/proposal/save/temp', [App\Http\Controllers\User\ProposalController::class, 'saveTempProposal'])->name('proposal.save.template');
    Route::post('/proposal/generate/ai', [App\Http\Controllers\User\ProposalController::class, 'aiGenerateProposal'])->name('proposal.ai.generate');
    Route::post('/proposal/generate/ai/pdf', [App\Http\Controllers\User\ProposalController::class, 'aiGenerateProposalPdf'])->name('proposal.ai.generate.pdf');

    Route::post('/proposal/reviewer/get', [App\Http\Controllers\User\ProposalController::class, 'reviewerGetData'])->name('proposal.reviewer.get');
    Route::post('/proposal/reviewer/add', [App\Http\Controllers\User\ProposalController::class, 'reviewerAddData'])->name('proposal.reviewer.add');
    Route::post('/proposal/reviewer/delete', [App\Http\Controllers\User\ProposalController::class, 'reviewerDeleteData'])->name('proposal.reviewer.delete');

    Route::post('/proposal/witness/get', [App\Http\Controllers\User\ProposalController::class, 'witnessGetData'])->name('proposal.witness.get');
    Route::post('/proposal/witness/add', [App\Http\Controllers\User\ProposalController::class, 'witnessAddData'])->name('proposal.witness.add');
    Route::post('/proposal/witness/delete', [App\Http\Controllers\User\ProposalController::class, 'witnessDeleteData'])->name('proposal.witness.delete');
    Route::post('/proxy/summary', [App\Http\Controllers\User\ProposalController::class, 'proxySummary'])->name('proxy_summary');
    Route::get('/download/proposal/{slug}', [App\Http\Controllers\Common\PdfController::class, 'downloadProposal'])->name('proposal.download');

    // ------------- Template
    Route::get('/templates/{type}', [App\Http\Controllers\Common\TemplateController::class, 'index'])->name('template');
    Route::post('/templates/get', [App\Http\Controllers\Common\TemplateController::class, 'getTemplates'])->name('template.get');
    Route::get('/categories', [App\Http\Controllers\Common\CategoryController::class, 'index'])->name('categories');
    Route::get('/categories/get', [App\Http\Controllers\Common\CategoryController::class, 'getData'])->name('categories.get');
    Route::post('/category/create', [App\Http\Controllers\Common\CategoryController::class, 'create'])->name('category.create');
    Route::get('/category/get', [App\Http\Controllers\Common\CategoryController::class, 'getCategory'])->name('category.get');
    Route::post('/category/update', [App\Http\Controllers\Common\CategoryController::class, 'updateCategory'])->name('category.update');
    Route::post('/category/delete', [App\Http\Controllers\Common\CategoryController::class, 'deleteCategory'])->name('category.delete');
    Route::post('/proposal/duplicate', [App\Http\Controllers\Common\TemplateController::class, 'duplicate'])->name('proposal.duplicate');

    // ---- Content
    Route::get('/content', [App\Http\Controllers\User\ContentController::class, 'index'])->name('content');
    Route::get('/content/create', [App\Http\Controllers\User\ContentController::class, 'create'])->name('content.create');
    Route::post('/content/store', [App\Http\Controllers\User\ContentController::class, 'store'])->name('content.store');
    Route::get('/content/get', [App\Http\Controllers\User\ContentController::class, 'getData'])->name('content.get');
    Route::get('/content/edit/{id}', [App\Http\Controllers\User\ContentController::class, 'edit'])->name('content.edit');
    Route::post('/content/update', [App\Http\Controllers\User\ContentController::class, 'update'])->name('content.update');
    Route::post('/content/update/individual', [App\Http\Controllers\User\ContentController::class, 'updateIndividual'])->name('content.update.individual');
    Route::get('/content/delete/{id}', [App\Http\Controllers\User\ContentController::class, 'delete'])->name('content.delete');

    // ---- Content Playlist
    Route::get('/content/playlist', [App\Http\Controllers\User\ContentPlaylistController::class, 'index'])->name('content.playlist');
    Route::get('/content/playlist/get', [App\Http\Controllers\User\ContentPlaylistController::class, 'getData'])->name('content.playlist.get');
    Route::post('/content/playlist/store', [App\Http\Controllers\User\ContentPlaylistController::class, 'store'])->name('content.playlist.create');
    Route::post('/content/playlist/edit', [App\Http\Controllers\User\ContentPlaylistController::class, 'edit'])->name('content.playlist.edit');
    Route::post('/content/playlist/update', [App\Http\Controllers\User\ContentPlaylistController::class, 'update'])->name('content.playlist.update');
    Route::post('/content/playlist/update/individual', [App\Http\Controllers\User\ContentPlaylistController::class, 'updateIndividual'])->name('content.playlist.update.individual');
    Route::post('/content/playlist/delete', [App\Http\Controllers\User\ContentPlaylistController::class, 'delete'])->name('content.playlist.delete');
    Route::post('/playlist/add/video', [App\Http\Controllers\User\ContentPlaylistController::class, 'addVideo'])->name('playlist.add.video');
    Route::post('/content/delete/video', [App\Http\Controllers\User\ContentPlaylistController::class, 'deleteVideo'])->name('playlist.video.delete');

    // ---- Youtube Playlist
    Route::get('/youtube/playlist', [App\Http\Controllers\User\YoutubePlaylistController::class, 'index'])->name('youtube.playlist');
    Route::get('/youtube/playlist/get', [App\Http\Controllers\User\YoutubePlaylistController::class, 'getData'])->name('youtube.playlist.get');
    Route::post('/youtube/playlist/store', [App\Http\Controllers\User\YoutubePlaylistController::class, 'store'])->name('youtube.playlist.store');
    Route::post('/youtube/playlist/visibility', [App\Http\Controllers\User\YoutubePlaylistController::class, 'visibility'])->name('youtube.playlist.visibility');
    Route::post('/youtube/playlist/edit', [App\Http\Controllers\User\YoutubePlaylistController::class, 'edit'])->name('youtube.playlist.edit');
    Route::post('/youtube/playlist/update', [App\Http\Controllers\User\YoutubePlaylistController::class, 'update'])->name('youtube.playlist.update');
    Route::post('/youtube/playlist/delete', [App\Http\Controllers\User\YoutubePlaylistController::class, 'delete'])->name('youtube.playlist.delete');

    // ---- view Playlist
    Route::get('/view/playlist', [App\Http\Controllers\User\ViewPlaylistController::class, 'index'])->name('view.playlist');
    Route::post('/view/playlist/get', [App\Http\Controllers\User\ViewPlaylistController::class, 'getItems'])->name('view.playlist.get');
    Route::post('/playlist/label/add', [App\Http\Controllers\User\ViewPlaylistController::class, 'addLabel'])->name('playlist.label.add');
    Route::post('/playlist/label/select', [App\Http\Controllers\User\ViewPlaylistController::class, 'selectLabel'])->name('playlist.label.select');
    Route::post('/playlist/label/update', [App\Http\Controllers\User\ViewPlaylistController::class, 'updateLabel'])->name('playlist.label.update');
    Route::post('/playlist/label/delete', [App\Http\Controllers\User\ViewPlaylistController::class, 'deleteLabel'])->name('playlist.label.delete');
    Route::post('/label/add/video', [App\Http\Controllers\User\ViewPlaylistController::class, 'labelAddVideo'])->name('label.add.video');

    Route::post('/youtube/get', [YoutubeController::class, 'get'])->name('youtube.get');
    Route::post('/youtube/data', [YoutubeController::class, 'data'])->name('youtube.data');
    Route::post('/youtube/playlist/data', [YoutubeController::class, 'playlistData'])->name('youtube.playlist.data');
    Route::post('/youtube/player', [YoutubeController::class, 'playerData'])->name('youtube.player.data');

    Route::prefix('profile')->name('profile.')->middleware('auth')->group(function () {
        Route::get('/', [App\Http\Controllers\User\ProfileController::class, 'getProfile'])->name('details');
        Route::post('/update', [App\Http\Controllers\User\ProfileController::class, 'updateProfile'])->name('update');
        Route::post('/change-password', [App\Http\Controllers\User\ProfileController::class, 'changePassword'])->name('change-password');
    });
});

// Admin
Route::middleware('auth')->prefix('super-admin')->name('super-admin.')->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\AdminController::class, 'index'])->name('index');
    Route::get('/users', [App\Http\Controllers\Admin\AdminController::class, 'users'])->name('users');
    Route::get('/users-searchsubmit', [App\Http\Controllers\Admin\AdminController::class, 'usersSearchSubmit'])->name('users.searchsubmit');
    Route::post('/users-plansubmit', [App\Http\Controllers\Admin\AdminController::class, 'usersPlanSubmit'])->name('userplansubmit');


    Route::get('/create', [App\Http\Controllers\Admin\AdminController::class, 'create'])->name('create');
    Route::post('/store', [App\Http\Controllers\Admin\AdminController::class, 'store'])->name('store');
    Route::get('/edit/{user}', [App\Http\Controllers\Admin\AdminController::class, 'edit'])->name('edit');
    Route::put('/update/{user}', [App\Http\Controllers\Admin\AdminController::class, 'update'])->name('update');
    Route::delete('/delete/{user}', [App\Http\Controllers\Admin\AdminController::class, 'delete'])->name('destroy');
    Route::get('/update/status/{user_id}/{status}', [App\Http\Controllers\Admin\AdminController::class, 'updateStatus'])->name('status');

    // ------------- Plan Routes
    Route::get('/plans', [App\Http\Controllers\Admin\PlanController::class, 'index'])->name('plans');
    Route::get('/plans/get', [App\Http\Controllers\Admin\PlanController::class, 'getPlans'])->name('plans.get');
    Route::post('/plan/create', [App\Http\Controllers\Admin\PlanController::class, 'create'])->name('plan.create');
    Route::get('/plan/get', [App\Http\Controllers\Admin\PlanController::class, 'getPlan'])->name('plan.get');
    Route::post('/plan/update', [App\Http\Controllers\Admin\PlanController::class, 'updatePlan'])->name('plan.update');
    Route::post('/plan/delete', [App\Http\Controllers\Admin\PlanController::class, 'deletePlan'])->name('plan.delete');

    // ------------- Orders Routes
    Route::get('/orders', [App\Http\Controllers\Admin\OrderController::class, 'index'])->name('orders');
    Route::get('/orders/get', [App\Http\Controllers\Admin\OrderController::class, 'getOrders'])->name('orders.get');
    Route::post('/orders/active', [App\Http\Controllers\Admin\OrderController::class, 'activeOrders'])->name('orders.active');

    // Roles
    Route::resource('roles', App\Http\Controllers\RolesController::class);
    // Permissions
    Route::resource('permissions', App\Http\Controllers\PermissionsController::class);

    // ------------- Template
    Route::get('/templates/{type}', [App\Http\Controllers\Common\TemplateController::class, 'index'])->name('template');
    Route::post('/templates/get', [App\Http\Controllers\Common\TemplateController::class, 'getTemplates'])->name('template.get');
    Route::post('/templates/add', [App\Http\Controllers\Common\TemplateController::class, 'addTemplates'])->name('template.add');
    Route::get('/categories', [App\Http\Controllers\Common\CategoryController::class, 'index'])->name('categories');
    Route::get('/categories/get', [App\Http\Controllers\Common\CategoryController::class, 'getData'])->name('categories.get');
    Route::post('/category/create', [App\Http\Controllers\Common\CategoryController::class, 'create'])->name('category.create');
    Route::get('/category/get', [App\Http\Controllers\Common\CategoryController::class, 'getCategory'])->name('category.get');
    Route::post('/category/update', [App\Http\Controllers\Common\CategoryController::class, 'updateCategory'])->name('category.update');
    Route::post('/category/delete', [App\Http\Controllers\Common\CategoryController::class, 'deleteCategory'])->name('category.delete');
    Route::post('/proposal/duplicate', [App\Http\Controllers\Common\TemplateController::class, 'duplicate'])->name('proposal.duplicate');

    // ------------- Proposal Routes
    Route::get('/proposals/inbox', [App\Http\Controllers\Admin\ProposalController::class, 'index'])->name('proposals.inbox');
    Route::get('/proposals/send', [App\Http\Controllers\Admin\ProposalController::class, 'index'])->name('proposals.send');
    Route::get('/proposals/manage', [App\Http\Controllers\Admin\ProposalController::class, 'index'])->name('proposals.manage');
    Route::get('/proposals/get/{type}', [App\Http\Controllers\Admin\ProposalController::class, 'getData'])->name('proposals.get');
    Route::get('/section/get', [App\Http\Controllers\Admin\ProposalController::class, 'getSection'])->name('section.get');
    Route::post('/section/add', [App\Http\Controllers\Admin\ProposalController::class, 'addSection'])->name('section.add');
    Route::post('/section/update', [App\Http\Controllers\Admin\ProposalController::class, 'updateSection'])->name('section.update');
    Route::post('/section/delete', [App\Http\Controllers\Admin\ProposalController::class, 'deleteSection'])->name('section.delete');
    Route::post('/signature/get', [App\Http\Controllers\Admin\ProposalController::class, 'getSignature'])->name('signature.get');
    Route::post('/signature/save', [App\Http\Controllers\Admin\ProposalController::class, 'saveSignature'])->name('signature.save');
    Route::post('/proposal/create', [App\Http\Controllers\Admin\ProposalController::class, 'create'])->name('proposal.create');
    Route::get('/proposal/show/{slug}', [App\Http\Controllers\Admin\ProposalController::class, 'showProposal'])->name('proposal.show');
    Route::get('/proposal/load/{slug}', [App\Http\Controllers\Admin\ProposalController::class, 'loadData'])->name('proposal.load');
    Route::post('/proposal/update', [App\Http\Controllers\Admin\ProposalController::class, 'updateData'])->name('proposal.update');
    Route::post('/proposal/delete', [App\Http\Controllers\Admin\ProposalController::class, 'deleteData'])->name('proposal.delete');
    Route::post('/proposal/send', [App\Http\Controllers\Admin\ProposalController::class, 'sendProposal'])->name('proposal.send');
    Route::post('/proposal/save/temp', [App\Http\Controllers\Admin\ProposalController::class, 'saveTempProposal'])->name('proposal.save.template');

    // Profile Routes
    Route::prefix('profile')->name('profile.')->middleware('auth')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\ProfileController::class, 'getProfile'])->name('detail');
        Route::post('/update', [App\Http\Controllers\Admin\ProfileController::class, 'updateProfile'])->name('update');
        Route::post('/settings/update', [App\Http\Controllers\Admin\ProfileController::class, 'updateSettings'])->name('settings.update');
        Route::post('/change-password', [App\Http\Controllers\Admin\ProfileController::class, 'changePassword'])->name('change-password');
    });

    Route::prefix('traffic')->name('traffic.')->middleware('auth')->group(function () {
        Route::get('/visitor', [App\Http\Controllers\Admin\TrafficController::class, 'visitorIndex'])->name('visitor');
        Route::get('/visitor/get', [App\Http\Controllers\Admin\TrafficController::class, 'getVisitorData'])->name('visitor.get');
        Route::get('/user', [App\Http\Controllers\Admin\TrafficController::class, 'userIndex'])->name('user');
        Route::get('/user/get', [App\Http\Controllers\Admin\TrafficController::class, 'getUserData'])->name('user.get');
    });

    // ------------- Pages Routes
    Route::get('/page/{slug}', [PageController::class, 'index'])->name('page');
    Route::post('/page/publish', [PageController::class, 'publish'])->name('page.publish');
    // Route::get('/clients/get', [ClientController::class, 'getClients'])->name('clients.get');
    // Route::post('/client/create', [ClientController::class, 'create'])->name('client.create');
    // Route::get('/client/get', [ClientController::class, 'getClient'])->name('client.get');
    // Route::post('/client/update', [ClientController::class, 'updateClient'])->name('client.update');
    // Route::post('/client/delete', [ClientController::class, 'deleteClient'])->name('client.delete');


    // ------------- Category
    // Route::get('/categories', [CategoryController::class, 'index'])->name('categories');
    // Route::get('/categories/get', [CategoryController::class, 'getData'])->name('categories.get');
    // Route::post('/category/create', [CategoryController::class, 'create'])->name('category.create');
    // Route::get('/category/get', [CategoryController::class, 'getCategory'])->name('category.get');
    // Route::post('/category/update', [CategoryController::class, 'updateCategory'])->name('category.update');
    // Route::post('/category/delete', [CategoryController::class, 'deleteCategory'])->name('category.delete');

    // ------------- Category
    Route::get('/requests', [App\Http\Controllers\Admin\RequestController::class, 'index'])->name('requests');
    Route::get('/requests/get', [App\Http\Controllers\Admin\RequestController::class, 'getData'])->name('requests.get');
    Route::post('/requests/change/status', [App\Http\Controllers\Admin\RequestController::class, 'changeStatus'])->name('requests.change.status');


    Route::get('/import-users', [App\Http\Controllers\Admin\AdminController::class, 'importUsers'])->name('import');
    Route::post('/upload-users', [App\Http\Controllers\Admin\AdminController::class, 'uploadUsers'])->name('upload');

    Route::get('export/', [App\Http\Controllers\Admin\AdminController::class, 'export'])->name('export');

    // send email
    Route::post('/send-email', [EmailController::class, 'sendEmail'])->name('send.email');


    // ------------- Work
    Route::get('/works', [App\Http\Controllers\Admin\WorkController::class, 'index'])->name('works');
    Route::get('/works/get', [App\Http\Controllers\Admin\WorkController::class, 'getData'])->name('works.get');
    Route::post('/work/create', [App\Http\Controllers\Admin\WorkController::class, 'create'])->name('work.create');
    Route::get('/work/get', [App\Http\Controllers\Admin\WorkController::class, 'getWork'])->name('work.get');
    Route::post('/work/update', [App\Http\Controllers\Admin\WorkController::class, 'updateWork'])->name('work.update');
    Route::post('/work/delete', [App\Http\Controllers\Admin\WorkController::class, 'deleteWork'])->name('work.delete');

    // ------------- Work

    // ------------- HomeWorkFeature
    Route::get('/home-feature-works', [App\Http\Controllers\Admin\HomeWorkController::class, 'index'])->name('home.works');
    Route::get('/home-feature-works/get', [App\Http\Controllers\Admin\HomeWorkController::class, 'getData'])->name('home.works.get');
    Route::post('/home-feature-work/create', [App\Http\Controllers\Admin\HomeWorkController::class, 'create'])->name('home.work.create');
    Route::get('/home-feature-work/get', [App\Http\Controllers\Admin\HomeWorkController::class, 'getWork'])->name('home.work.get');
    Route::post('/home-feature-work/update', [App\Http\Controllers\Admin\HomeWorkController::class, 'updateWork'])->name('home.work.update');
    Route::post('/home-feature-work/delete', [App\Http\Controllers\Admin\HomeWorkController::class, 'deleteWork'])->name('home.work.delete');

    // ------------- HomeWorkFeature

    // ------------- Blog Category
    Route::get('/blog-categories', [App\Http\Controllers\Admin\BlogCategoryController::class, 'index'])->name('blog.categories');
    Route::get('/blog-categories/get', [App\Http\Controllers\Admin\BlogCategoryController::class, 'getData'])->name('blog.categories.get');
    Route::post('/blog-category/create', [App\Http\Controllers\Admin\BlogCategoryController::class, 'create'])->name('blog.category.create');
    Route::get('/blog-category/get', [App\Http\Controllers\Admin\BlogCategoryController::class, 'getBlogCategory'])->name('blog.category.get');
    Route::post('/blog-category/update', [App\Http\Controllers\Admin\BlogCategoryController::class, 'updateBlogCategory'])->name('blog.category.update');
    Route::post('/blog-category/delete', [App\Http\Controllers\Admin\BlogCategoryController::class, 'deleteBlogCategory'])->name('blog.category.delete');

    // ------------- Blog Category

    // ------------- Blog
    Route::get('/blogs', [App\Http\Controllers\Admin\BlogController::class, 'index'])->name('blogs');
    Route::get('/blogs/get', [App\Http\Controllers\Admin\BlogController::class, 'getData'])->name('blogs.get');
    Route::post('/blog/create', [App\Http\Controllers\Admin\BlogController::class, 'create'])->name('blog.create');
    Route::get('/blog/get', [App\Http\Controllers\Admin\BlogController::class, 'getBlog'])->name('blog.get');
    Route::post('/blog/update', [App\Http\Controllers\Admin\BlogController::class, 'updateBlog'])->name('blog.update');
    Route::post('/blog/delete', [App\Http\Controllers\Admin\BlogController::class, 'deleteBlog'])->name('blog.delete');

    Route::get('/blog-all-categories', [App\Http\Controllers\Admin\BlogController::class, 'getAllBlogCategories'])->name('blog.allcategories.get');

    // ------------- Blog

    // ------------- Organisation
    Route::get('/organisations', [App\Http\Controllers\Admin\OrganisationController::class, 'index'])->name('organisations');
    Route::get('/organisations/get', [App\Http\Controllers\Admin\OrganisationController::class, 'getData'])->name('organisations.get');
    Route::post('/organisation/create', [App\Http\Controllers\Admin\OrganisationController::class, 'create'])->name('organisation.create');
    Route::get('/organisation/get', [App\Http\Controllers\Admin\OrganisationController::class, 'getOrganisation'])->name('organisation.get');
    Route::post('/organisation/update', [App\Http\Controllers\Admin\OrganisationController::class, 'updateOrganisation'])->name('organisation.update');
    Route::post('/organisation/delete', [App\Http\Controllers\Admin\OrganisationController::class, 'deleteOrganisation'])->name('organisation.delete');

    // ------------- Organisation

    // ------------- faq
    Route::get('/faqs', [App\Http\Controllers\Admin\FaqController::class, 'index'])->name('faqs');
    Route::get('/faqs/get', [App\Http\Controllers\Admin\FaqController::class, 'getData'])->name('faqs.get');
    Route::post('/faq/create', [App\Http\Controllers\Admin\FaqController::class, 'create'])->name('faq.create');
    Route::get('/faq/get', [App\Http\Controllers\Admin\FaqController::class, 'getFaq'])->name('faq.get');
    Route::post('/faq/update', [App\Http\Controllers\Admin\FaqController::class, 'updateFaq'])->name('faq.update');
    Route::post('/faq/delete', [App\Http\Controllers\Admin\FaqController::class, 'deleteFaq'])->name('faq.delete');

    // ------------- faq

    // ------------- contact
    Route::get('/contacts', [App\Http\Controllers\Admin\ContactController::class, 'index'])->name('contacts');
    Route::get('/contacts/get', [App\Http\Controllers\Admin\ContactController::class, 'getData'])->name('contacts.get');
    Route::post('/contact/delete', [App\Http\Controllers\Admin\ContactController::class, 'deleteContact'])->name('contact.delete');

    // ------------- contact


    // ------------- Res Category
    Route::get('/resource-categories', [App\Http\Controllers\Admin\ResourceCategoryController::class, 'index'])->name('resource.categories');
    Route::get('/resource-categories/get', [App\Http\Controllers\Admin\ResourceCategoryController::class, 'getData'])->name('resource.categories.get');
    Route::post('/resource-category/create', [App\Http\Controllers\Admin\ResourceCategoryController::class, 'create'])->name('resource.category.create');
    Route::get('/resource-category/get', [App\Http\Controllers\Admin\ResourceCategoryController::class, 'getResourceCategory'])->name('resource.category.get');
    Route::post('/resource-category/update', [App\Http\Controllers\Admin\ResourceCategoryController::class, 'updateResourceCategory'])->name('resource.category.update');
    Route::post('/resource-category/delete', [App\Http\Controllers\Admin\ResourceCategoryController::class, 'deleteResourceCategory'])->name('resource.category.delete');

    // ------------- Res Category

    // ------------- Resource
    Route::get('/resources', [App\Http\Controllers\Admin\ResourceController::class, 'index'])->name('resources');
    Route::get('/resources/get', [App\Http\Controllers\Admin\ResourceController::class, 'getData'])->name('resources.get');
    Route::post('/resource/create', [App\Http\Controllers\Admin\ResourceController::class, 'create'])->name('resource.create');
    Route::get('/resource/get', [App\Http\Controllers\Admin\ResourceController::class, 'getResource'])->name('resource.get');
    Route::post('/resource/update', [App\Http\Controllers\Admin\ResourceController::class, 'updateResource'])->name('resource.update');
    Route::post('/resource/delete', [App\Http\Controllers\Admin\ResourceController::class, 'deleteResource'])->name('resource.delete');

    Route::get('/resource-all-categories', [App\Http\Controllers\Admin\ResourceController::class, 'getAllResourceCategories'])->name('resource.allcategories.get');

    // ------------- Resource

    // ------------- subscribe
    Route::get('/subscribes', [App\Http\Controllers\Admin\SubscribeController::class, 'index'])->name('subscribes');
    Route::get('/subscribes/get', [App\Http\Controllers\Admin\SubscribeController::class, 'getData'])->name('subscribes.get');
    Route::post('/subscribe/delete', [App\Http\Controllers\Admin\SubscribeController::class, 'deleteSubscribe'])->name('subscribe.delete');

    // ------------- subscribe

    // ------------- demo request
    Route::get('/demo-requests', [App\Http\Controllers\Admin\DemoRequestController::class, 'index'])->name('demo-requests');
    Route::get('/demo-requests/get', [App\Http\Controllers\Admin\DemoRequestController::class, 'getData'])->name('demo-requests.get');
    Route::post('/demo-request/delete', [App\Http\Controllers\Admin\DemoRequestController::class, 'deleteDemoRequest'])->name('demo-request.delete');

    // ------------- demo request

    // ------------- Plan Request
    Route::get('/plan-requests', [App\Http\Controllers\Admin\PlanRequestController::class, 'index'])->name('plan-requests');
    Route::get('/plan-requests/get', [App\Http\Controllers\Admin\PlanRequestController::class, 'getData'])->name('plan-requests.get');
    Route::post('/plan-request/delete', [App\Http\Controllers\Admin\PlanRequestController::class, 'deletePlan'])->name('plan-request.delete');

    // ------------- Plan Request

});
