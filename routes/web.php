<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'landing'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/how-it-works', [PageController::class, 'howItWorks'])->name('how.it.works');
Route::get('/copy-trading', [PageController::class, 'copyTrading'])->name('copy.trading');
Route::get('/crypto', [PageController::class, 'crypto'])->name('markets.crypto');
Route::get('/precious-metals', [PageController::class, 'preciousMetals'])->name('markets.metals');
Route::get('/stock-options', [PageController::class, 'stockOptions'])->name('markets.stocks');
Route::get('/futures', [PageController::class, 'futures'])->name('markets.futures');
Route::get('/green-energy', [PageController::class, 'greenEnergy'])->name('markets.energy');
Route::get('/security', [PageController::class, 'security'])->name('security');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'contactSubmit'])->name('contact.submit');
Route::post('/newsletter', [PageController::class, 'newsletter'])->name('newsletter.submit');
Route::get('/blogs', [PageController::class, 'blogs'])->name('blogs');
Route::get('/investment/plan', [PageController::class, 'investmentPlan'])->name('investment.plan');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::get('/forgot/password', [AuthController::class, 'showForgotPassword'])->name('forgot.password');
Route::post('/forgot/password', [AuthController::class, 'forgotPassword'])->name('forgot.password.submit');
Route::get('/reset/password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset/password', [AuthController::class, 'resetPassword'])->name('password.reset.submit');

Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');
Route::get('/admin/password/reset', [AdminController::class, 'showPasswordReset'])->name('admin.password.reset');
Route::post('/admin/password/reset', [AdminController::class, 'passwordReset'])->name('admin.password.reset.submit');

Route::middleware(['auth', 'suspended'])->group(function (): void {
    Route::get('/home', [PageController::class, 'home']);
    Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard/crypto-prices', [PageController::class, 'cryptoPrices'])->name('dashboard.crypto.prices');
    Route::get('/deposit', [PageController::class, 'deposit'])->name('deposit');
    Route::get('/deposit/payment', [PageController::class, 'depositPayment'])->name('deposit.payment');
    Route::get('/dashboard/payment', [PageController::class, 'depositPayment'])->name('dashboard.payment');
    Route::post('/deposit', [PageController::class, 'storeDeposit'])->name('deposit.submit');
    Route::post('/invest', [PageController::class, 'storeInvestment'])->name('invest.submit');
    Route::get('/confirm-password', [AuthController::class, 'showConfirmPassword'])->name('password.confirm');
    Route::post('/confirm-password', [AuthController::class, 'confirmPassword'])->name('password.confirm.store');
    Route::get('/withdraw', [PageController::class, 'withdraw'])->middleware('password.confirm')->name('withdraw');
    Route::post('/withdraw', [PageController::class, 'storeWithdraw'])->middleware('password.confirm')->name('withdraw.submit');
    Route::get('/ticket', [PageController::class, 'ticket'])->name('ticket');
    Route::post('/ticket', [PageController::class, 'storeTicket'])->name('ticket.submit');
    Route::get('/kyc', [PageController::class, 'kyc'])->name('kyc');
    Route::post('/kyc', [PageController::class, 'storeKyc'])->name('kyc.submit');
    Route::get('/notification', [PageController::class, 'notification'])->name('notification');
    Route::get('/logs', [PageController::class, 'logs'])->name('logs');
    Route::get('/history', [PageController::class, 'history'])->name('user.history');
    Route::get('/traders', [PageController::class, 'traders'])->name('traders');
    Route::post('/traders/search', [PageController::class, 'traderSearch'])->name('traders.search');
    Route::post('/traders/copy', [PageController::class, 'copyTrader'])->name('traders.copy');
    Route::get('/traders/{trader}', [PageController::class, 'traderOverview'])->whereNumber('trader')->name('traders.show');
    Route::get('/viewtrader/{trader}', [PageController::class, 'traderOverview'])->whereNumber('trader')->name('viewtrader');
    Route::get('/2fa', [PageController::class, 'twoFactor'])->name('two.factor');
    Route::get('/reset-password', [PageController::class, 'resetPassword'])->name('user.password.reset');
    Route::post('/reset-password', [PageController::class, 'updatePassword'])->name('user.password.update');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::middleware(['auth', 'suspended', 'admin'])->prefix('admin')->group(function (): void {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/plan', [AdminController::class, 'plans'])->name('admin.plans');
    Route::get('/plan/create', [AdminController::class, 'planCreate'])->name('admin.plan.create');
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::post('/users/{user}/balance', [AdminController::class, 'adjustBalance'])->name('admin.users.balance');
    Route::post('/users/{user}/suspend', [AdminController::class, 'toggleSuspension'])->name('admin.users.suspend');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.destroy');
    Route::get('/pages', [AdminController::class, 'pages'])->name('admin.pages');
    Route::get('/pages/create', [AdminController::class, 'pageCreate'])->name('admin.page.create');
    Route::get('/gateway', [AdminController::class, 'gateways'])->name('admin.gateways');
    Route::get('/requests', [AdminController::class, 'requests'])->name('admin.requests');
    Route::post('/requests/{userRequest}/{action}', [AdminController::class, 'updateRequestStatus'])->whereIn('action', ['accept', 'reject'])->name('admin.requests.update');
    Route::get('/ticket', [AdminController::class, 'tickets'])->name('admin.tickets');
    Route::get('/withdraw/pending', [AdminController::class, 'withdrawPending'])->name('admin.withdraw.pending');
    Route::get('/wallets', [AdminController::class, 'wallets'])->name('admin.wallets');
    Route::post('/wallets', [AdminController::class, 'storeWallet'])->name('admin.wallets.store');
    Route::put('/wallets', [AdminController::class, 'updateWallets'])->name('admin.wallets.update');
    Route::delete('/wallets/{wallet}', [AdminController::class, 'destroyWallet'])->name('admin.wallets.destroy');
    Route::get('/profile', [AdminController::class, 'profile'])->name('admin.profile');
    Route::get('/language', [AdminController::class, 'languages'])->name('admin.languages');
    Route::get('/logout', [AdminController::class, 'logout'])->name('admin.logout');
    Route::post('/logout', [AdminController::class, 'logout']);
});
