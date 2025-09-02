<?php

use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\GiftCardController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\NewsLetterController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\PlanItemController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\TestimonyController;
use App\Http\Controllers\Admin\TranslationController;
use App\Http\Controllers\Admin\UserController;

use App\Http\Controllers\Manager\HomeController as ManagerHomeController;
use App\Http\Controllers\Manager\GiftCardController as ManagerGiftCardController;
use App\Http\Controllers\Manager\OrderController as ManagerOrderController;
use App\Http\Controllers\Manager\ClientController as ManagerClientController;
use App\Http\Controllers\Manager\PartnerController as ManagerPartnerController;

use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Site\SitePartnerController;
use App\Http\Controllers\Site\SiteGiftCardController;
use App\Http\Controllers\Site\SiteCategoryController;
use App\Http\Controllers\Site\SiteController;

use App\Http\Controllers\Partner\HomeController as PartnerDashboardController;
use App\Http\Controllers\Partner\GiftCardController as PartnerGiftCardController;
use App\Http\Controllers\Partner\OrderController as PartnerOrderController;
use App\Http\Controllers\Partner\SubscriptionController as PartnerSubscriptionController;

use App\Http\Controllers\Client\HomeController as ClientDashboardController;
use App\Http\Controllers\Client\GiftCardController as ClientGiftCardController;
use App\Http\Controllers\Client\OrderController as ClientOrderController;
use App\Http\Controllers\Site\LangController;
use App\Http\Controllers\Site\SiteCartController;
use App\Http\Controllers\Site\SiteGiftCardCustomizationController;
use App\Http\Controllers\Site\StripeController;
use App\Http\Controllers\Site\SubscriptionController;
use App\Http\Controllers\Site\SiteGiftCardGenerationController;
use Illuminate\Auth\Middleware\EnsureEmailIsVerified;
use Illuminate\Support\Facades\Route;

use \App\Http\Controllers\Partner\PartnerStripeController;

//siteController
Route::get('/', [SiteController::class, 'index'])->name('home');
Route::get('/partners', [SitePartnerController::class, 'index'])->name('partners');
Route::get('/partners/{partner}/giftcards', [SitePartnerController::class, 'showGiftCards'])->name('partners.giftcards');
Route::get('/howitsworks', [SiteController::class, 'howitsworks'])->name('howitsworks');
Route::get('forcompanies', [SiteController::class, 'forCompanies'])->name('forcompanies');
Route::get('/about', [SiteController::class, 'about'])->name('about');
Route::get('/terms', [SiteController::class, 'terms'])->name('terms');
Route::get('/privacy', [SiteController::class, 'privacy'])->name('privacy');
Route::get('/contact', [SiteController::class, 'contact'])->name('contact');
Route::post('/contact', [SiteController::class, 'sendContact'])->name('contact.send');
Route::get('/cities/search', [SiteController::class, 'search'])->name('cities');
Route::post('/newsletters', [SiteController::class, 'saveNewsLetters'])->name('newsletters.save');

Route::get('/cities/search', [SiteGiftCardController::class, 'searchCities'])->name('cities.search');
Route::get('/giftcards', [SiteGiftCardController::class, 'index'])->name('giftcards.index');
Route::get('/giftcards/{id}', [SiteGiftCardController::class, 'show'])->name('giftcards.show');
Route::get('/categories', [SiteCategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{id}', [SiteCategoryController::class, 'show'])->name('categories.show');
Route::get('/partners', [SitePartnerController::class, 'index'])->name('partners.index');
Route::get('/partners/{id}', [SitePartnerController::class, 'show'])->name('partners.show');

//Route for changing language
Route::get('lang/{locale}', [LangController::class, 'changeLang'])->name('lang.switch');


Route::get('/register', [RegisterController::class, 'register'])->name('register');
Route::post('/register', [RegisterController::class, 'registerPost'])->name('register.submit');
Route::get('/login', [LoginController::class, 'login'])->name('login');
Route::post('/login', [LoginController::class, 'loginPost'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth:clients,partners,managers,web'])->group(function () {
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])->name('verification.verify');

    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])->middleware('throttle:6,1')->name('verification.send');
});

//Routes for Cart

Route::get('/panier', [SiteCartController::class, 'index'])->name('cart.index');
Route::get('/panier/{id}/add', [SiteCartController::class, 'add'])->name('cart.add');
Route::put('/panier/{id}', [SiteCartController::class, 'update'])->name('cart.update');
Route::delete('/panier/{id}', [SiteCartController::class, 'destroy'])->name('cart.destroy');
Route::delete('/panier', [SiteCartController::class, 'empty'])->name('cart.empty');

Route::post('/checkout', [StripeController::class, 'checkout'])->name('checkout');

Route::get('/checkout/success', [StripeController::class, 'success'])->name('checkout.success');
Route::get('/checkout/cancel', [StripeController::class, 'cancel'])->name('checkout.cancel');

// Routes pour le tableau de bord partenaire
Route::middleware(['auth:partners', EnsureEmailIsVerified::class])->prefix('partner')->as('partner.')->group(function () {

    // Dashboard accessible sans abonnement
    Route::get('/', [PartnerDashboardController::class, 'index'])->name('index');

    // Abonnement (libre d'accès)
    Route::resource('subscriptions', PartnerSubscriptionController::class);

    // Routes protégées par abonnement actif
    //Route::middleware([EnsureSubscriptionIsActive::class])->group(function () {
    Route::resource('giftcards', PartnerGiftCardController::class);
    Route::resource('orders', PartnerOrderController::class);
    // });
});


// Routes pour le tableau de bord client
Route::middleware([
    'auth:clients',
    EnsureEmailIsVerified::class
])->prefix('client')->as('client.')->group(function () {
    Route::get('/', [ClientDashboardController::class, 'index'])->name('index');
    Route::get('/show', [ClientDashboardController::class, 'showProfile'])->name('show');
    Route::put('/update', [ClientDashboardController::class, 'update'])->name('update');
    Route::resource('giftcards', ClientGiftCardController::class);
    Route::resource('orders', ClientOrderController::class);
});

Route::middleware([
    'auth:managers',
    EnsureEmailIsVerified::class
])->prefix('manager')->as('manager.')->group(function () {
    Route::get('/', [ManagerHomeController::class, 'index'])->name('index');
    // Resource routes
    Route::resource('giftcards', ManagerGiftCardController::class);
    Route::get('giftcards/{id}/status', [ManagerGiftCardController::class, 'updateStatus'])->name('giftcards.changeStatus');
    Route::resource('orders', ManagerOrderController::class);
    Route::resource('clients', ManagerClientController::class);
    Route::resource('partners', ManagerPartnerController::class);
    Route::get('partners/{partner}/validate', [ManagerPartnerController::class, 'validate'])->name('partners.validate');
    Route::get('partners/{partner}/invalidate', [ManagerPartnerController::class, 'invalidate'])->name('partners.invalidate');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    EnsureEmailIsVerified::class,
])->prefix('dashboard')->as('dashboard.')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('index');
    Route::resource('documents', DocumentController::class);
    Route::resource('giftcards', GiftCardController::class);
    Route::get('giftcards/{id}/status', [GiftCardController::class, 'updateStatus'])->name('giftcards.changeStatus');
    Route::resource('members', MemberController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('giftcards', GiftCardController::class);
    Route::resource('orders', OrderController::class);
    Route::resource('plans', PlanController::class);
    Route::post('plans/items', [PlanController::class, 'storeItem'])->name('plans.items.store');
    Route::put('plans/items/{planItem}', [PlanController::class, 'updateItem'])->name('plans.items.update');
    Route::delete('plans/items/{planItem}', [PlanController::class, 'destroyItem'])->name('plans.items.destroy');
    Route::resource('planitems', PlanItemController::class);
    Route::resource('testimonies', TestimonyController::class);
    Route::resource('faqs', FaqController::class);
    Route::resource('clients', ClientController::class);
    Route::resource('partners', PartnerController::class);
    Route::get('partners/{partner}/validate', [PartnerController::class, 'validate'])->name('partners.validate');
    Route::get('partners/{partner}/invalidate', [PartnerController::class, 'invalidate'])->name('partners.invalidate');
    Route::resource('menus', MenuController::class);
    Route::resource('pages', PageController::class);
    Route::resource('contacts', ContactController::class);
    Route::resource('newsletters', NewsLetterController::class);
    Route::resource('users', UserController::class);
    Route::resource('roles', RoleController::class);
    Route::resource('translations', TranslationController::class);

    Route::get('plan', [HomeController::class, 'plan'])->name('plan');
    Route::post('plan', [HomeController::class, 'planPost'])->name('plan.post');
    Route::get('settings', [HomeController::class, 'settings'])->name('settings');
    Route::put('settings', [HomeController::class, 'settingsPost'])->name('settings.post');
    Route::get('about', [HomeController::class, 'about'])->name('about');
    Route::put('about', [HomeController::class, 'aboutPost'])->name('about.post');
    Route::get('terms', [HomeController::class, 'terms'])->name('terms');
    Route::put('terms', [HomeController::class, 'termsPost'])->name('terms.post');
    Route::get('privacy', [HomeController::class, 'privacy'])->name('privacy');
    Route::put('privacy', [HomeController::class, 'privacyPost'])->name('privacy.post');
    Route::get('images', [HomeController::class, 'images'])->name('images');
    Route::put('images', [HomeController::class, 'imagesPost'])->name('images.post');
});


// Routes pour la personnalisation des forfaits cadeaux
Route::prefix('giftcards')->name('giftcards.')->group(function () {

    // Page de personnalisation
    Route::get('{giftCard}/customize', [SiteGiftCardCustomizationController::class, 'customize'])
        ->name('customize');
    // Sauvegarder la personnalisation (AJAX)
    Route::post('customize/save', [SiteGiftCardCustomizationController::class, 'saveCustomization'])
        ->name('customize.save');
    // Aperçu de la carte personnalisée
    Route::get('preview', [SiteGiftCardCustomizationController::class, 'preview'])
        ->name('preview');
    // Traitement de l'achat personnalisé
    Route::post('purchase-customized', [SiteGiftCardCustomizationController::class, 'processCustomizedPurchase'])
        ->name('purchase.customized');
    // Génération du PDF (après achat)
    Route::get('pdf/{order}', [SiteGiftCardCustomizationController::class, 'generatePDF'])
        ->name('pdf.generate');
});
// Routes pour la gestion des abonnements
Route::get('/subscription-checkout/{plan}', [SubscriptionController::class, 'checkout'])->name('subscription.checkout');
Route::get('/subscription-success', [SubscriptionController::class, 'success'])->name('subscription.success');
Route::get('/subscription-cancel', [SubscriptionController::class, 'cancel'])->name('subscription.cancel');



// Routes pour la précharge des images Unsplash
Route::post('/gift-cards/refresh-images', [SiteGiftCardCustomizationController::class, 'refreshImages'])->name('gift-cards.refresh-images');


      
