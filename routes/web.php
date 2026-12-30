<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobOfferController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::view('/presentation', 'pages.about')->name('about');
Route::view('/mot-du-president', 'pages.president-message')->name('president.message');
Route::view('/kanigui-m-h-ouattara', 'pages.president-biography')->name('president.biography');
Route::view('/missions', 'pages.missions')->name('missions');
Route::view('/organigramme-gouvernance', 'pages.governance')->name('governance');
Route::view('/historique-des-presidents', 'pages.presidents')->name('presidents');

Route::view('/nos-representations', 'pages.representations')->name('representations');
Route::view('/nos-commissions', 'pages.commissions')->name('commissions');
Route::view('/secteurs-dactivites', 'pages.sectors')->name('sectors');
Route::view('/organisations-membre-fipme', 'pages.members')->name('members');

Route::get('/actualites', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/nos-evenements', [EventController::class, 'index'])->name('events');
Route::view('/web-tv', 'pages.videos')->name('videos');
Route::view('/galerie-photos-et-videos', 'pages.gallery')->name('gallery');

Route::get('/bibliotheque-documentaires', [DocumentController::class, 'index'])->name('library');
Route::get('/offres-demploi', [JobOfferController::class, 'index'])->name('jobs');
Route::view('/projet-inser-pharm-2026', 'pages.inser-pharm')->name('projects.inser-pharm');

Route::view('/associations', 'pages.membership', ['type' => 'associations'])->name('membership.associations');
Route::view('/entreprises', 'pages.membership', ['type' => 'companies'])->name('membership.companies');

Route::get('/nos-contacts', [ContactMessageController::class, 'create'])->name('contact.create');
Route::post('/nos-contacts', [ContactMessageController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');

/*
| Anciennes adresses du site WordPress, conservées pour le référencement.
*/
Route::permanentRedirect('/accueil', '/');
Route::permanentRedirect('/accueil-2', '/');
Route::permanentRedirect('/articles', '/actualites');
Route::permanentRedirect('/web-tv-2', '/web-tv');
Route::permanentRedirect('/les-6-commissions-techniques', '/nos-commissions');
Route::permanentRedirect('/les-6-commissions-techniques-2', '/nos-commissions');
Route::permanentRedirect('/biographie-et-mot-du-president', '/mot-du-president');

/*
| Administration du site.
*/
Route::prefix('admin')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/connexion', [Admin\SessionController::class, 'create'])->name('login');
        Route::post('/connexion', [Admin\SessionController::class, 'store'])->middleware('throttle:20,1')->name('login.store');
    });

    Route::middleware(['auth', 'auth.session'])->name('admin.')->group(function (): void {
        Route::get('/', Admin\DashboardController::class)->name('dashboard');
        Route::resource('articles', Admin\ArticleController::class)->except('show');
        Route::resource('slides', Admin\SlideController::class)->except('show');
        Route::put('/slides/{slide}/position', [Admin\SlideController::class, 'move'])->name('slides.move');
        Route::resource('activites', Admin\ActivityController::class)
            ->except('show')
            ->names('activities')
            ->parameter('activites', 'activity');
        Route::put('/activites/{activity}/position', [Admin\ActivityController::class, 'move'])->name('activities.move');
        Route::resource('flash-infos', Admin\NewsFlashController::class)
            ->except('show')
            ->names('news-flashes')
            ->parameter('flash-infos', 'flash');
        Route::resource('evenements', Admin\EventController::class)
            ->except('show')
            ->names('events')
            ->parameter('evenements', 'event');
        Route::resource('documents', Admin\DocumentController::class)->except('show');
        Route::resource('offres-demploi', Admin\JobOfferController::class)
            ->except('show')
            ->names('job-offers')
            ->parameter('offres-demploi', 'offer');
        Route::resource('messages', Admin\ContactMessageController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::resource('administrateurs', Admin\UserController::class)
            ->only(['index', 'create', 'store', 'destroy'])
            ->names('users')
            ->parameter('administrateurs', 'user');
        Route::get('/logo', [Admin\LogoController::class, 'edit'])->name('logo.edit');
        Route::put('/logo', [Admin\LogoController::class, 'update'])->name('logo.update');
        Route::get('/reseaux-sociaux', [Admin\SocialIconsController::class, 'edit'])->name('social-icons.edit');
        Route::put('/reseaux-sociaux', [Admin\SocialIconsController::class, 'update'])->name('social-icons.update');
        Route::get('/mon-compte', [Admin\AccountController::class, 'edit'])->name('account.edit');
        Route::put('/mon-compte', [Admin\AccountController::class, 'update'])->name('account.update');
        Route::put('/mon-compte/mot-de-passe', [Admin\PasswordController::class, 'update'])->name('password.update');
        Route::post('/deconnexion', [Admin\SessionController::class, 'destroy'])->name('logout');
    });
});

/*
| Les articles gardent leur adresse d'origine à la racine : cette route reste la dernière.
*/
Route::get('/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');
