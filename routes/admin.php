<?php

use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DesignController;
use App\Http\Controllers\Admin\DestinationController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\GhlController;
use App\Http\Controllers\Admin\GoogleAuthController;
use App\Http\Controllers\Admin\SecurityController;
use App\Http\Controllers\Admin\HomeItemController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\PackageImageController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SheetsController;
use App\Http\Controllers\Admin\TrustController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\TourTypeController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    // Guests only
    Route::middleware('guest:admin')->group(function () {
        Route::get('login', [AuthController::class, 'showLogin'])->name('login');
        Route::get('google', [GoogleAuthController::class, 'redirect'])->middleware('throttle:20,1')->name('google.redirect');
        Route::get('google/callback', [GoogleAuthController::class, 'callback'])->middleware('throttle:20,1')->name('google.callback');
        Route::post('login', [AuthController::class, 'login'])->name('login.attempt');   // throttled inside the controller (friendly message)
    });

    Route::middleware(['auth:admin', 'idle'])->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', DashboardController::class)->middleware('ability:dashboard')->name('dashboard');

        // Roles: see App\Support\AdminRoles. Each group below needs one ability.

        // Enquiries
        Route::middleware('ability:enquiries.manage')->get('enquiries/export', [EnquiryController::class, 'export'])->name('enquiries.export');
        Route::middleware('ability:enquiries.view')->group(function () {
            Route::get('enquiries', [EnquiryController::class, 'index'])->name('enquiries.index');
            Route::get('enquiries/{enquiry}', [EnquiryController::class, 'show'])->name('enquiries.show');
        });
        Route::middleware('ability:enquiries.manage')->group(function () {
            Route::post('enquiries/{enquiry}/status', [EnquiryController::class, 'status'])->name('enquiries.status');
            Route::post('enquiries/{enquiry}/notes', [EnquiryController::class, 'note'])->name('enquiries.note');
            Route::post('enquiries/{enquiry}/ghl', [EnquiryController::class, 'retryGhl'])->name('enquiries.ghl');
            Route::post('enquiries/{enquiry}/sheet', [EnquiryController::class, 'retrySheet'])->name('enquiries.sheet');
        });
        Route::middleware('ability:enquiries.delete')->delete('enquiries/{enquiry}', [EnquiryController::class, 'destroy'])->name('enquiries.destroy');

        // Website content (Editor and Admin)
        Route::middleware('ability:content')->group(function () {

            // Generic CRUD resources
            $crud = [
                'packages' => [PackageController::class, true],
                'tour-types' => [TourTypeController::class, false],
                'destinations' => [DestinationController::class, false],
                'faqs' => [FaqController::class, false],
                'testimonials' => [TestimonialController::class, false],
                'blog' => [BlogPostController::class, true],
                'home-items' => [HomeItemController::class, false],
                'content-pages' => [\App\Http\Controllers\Admin\ContentPageController::class, false],
            ];
            foreach ($crud as $uri => [$controller, $duplicate]) {
                Route::get($uri, [$controller, 'index'])->name("$uri.index");
                Route::get("$uri/create", [$controller, 'create'])->name("$uri.create");
                Route::post($uri, [$controller, 'store'])->name("$uri.store");
                Route::get("$uri/{id}/edit", [$controller, 'edit'])->whereNumber('id')->name("$uri.edit");
                Route::put("$uri/{id}", [$controller, 'update'])->whereNumber('id')->name("$uri.update");
                Route::delete("$uri/{id}", [$controller, 'destroy'])->whereNumber('id')->name("$uri.destroy");
                Route::post("$uri/{id}/move", [$controller, 'move'])->whereNumber('id')->name("$uri.move");
                if ($duplicate) {
                    Route::post("$uri/{id}/duplicate", [$controller, 'duplicate'])->whereNumber('id')->name("$uri.duplicate");
                }
            }

            // Package gallery
            Route::post('packages/{package}/images', [PackageImageController::class, 'store'])->name('package-images.store');
            Route::put('package-images/{image}', [PackageImageController::class, 'update'])->name('package-images.update');
            Route::post('package-images/{image}/move', [PackageImageController::class, 'move'])->name('package-images.move');
            Route::delete('package-images/{image}', [PackageImageController::class, 'destroy'])->name('package-images.destroy');

            // Quiz editor
            Route::get('quiz', [QuizController::class, 'index'])->name('quiz.index');
            Route::post('quiz/steps', [QuizController::class, 'storeStep'])->name('quiz.steps.store');
            Route::get('quiz/steps/{step}', [QuizController::class, 'edit'])->name('quiz.edit');
            Route::put('quiz/steps/{step}', [QuizController::class, 'updateStep'])->name('quiz.steps.update');
            Route::post('quiz/steps/{step}/toggle', [QuizController::class, 'toggleStep'])->name('quiz.steps.toggle');
            Route::post('quiz/steps/{step}/move', [QuizController::class, 'moveStep'])->name('quiz.steps.move');
            Route::delete('quiz/steps/{step}', [QuizController::class, 'destroyStep'])->name('quiz.steps.destroy');
            Route::post('quiz/steps/{step}/options', [QuizController::class, 'storeOption'])->name('quiz.options.store');
            Route::put('quiz/options/{option}', [QuizController::class, 'updateOption'])->name('quiz.options.update');
            Route::post('quiz/options/{option}/move', [QuizController::class, 'moveOption'])->name('quiz.options.move');
            Route::delete('quiz/options/{option}', [QuizController::class, 'destroyOption'])->name('quiz.options.destroy');


            // Pages, menus, media
            Route::get('pages', [PageController::class, 'index'])->name('pages.index');
            Route::get('pages/{page}/edit', [PageController::class, 'edit'])->name('pages.edit');
            Route::put('pages/{page}', [PageController::class, 'update'])->name('pages.update');

            Route::get('menus', [MenuController::class, 'edit'])->name('menus.edit');
            Route::put('menus', [MenuController::class, 'update'])->name('menus.update');
            Route::post('menus/reset', [MenuController::class, 'reset'])->name('menus.reset');

            Route::get('media', [MediaController::class, 'index'])->name('media.index');
            Route::post('media', [MediaController::class, 'store'])->name('media.store');
            Route::delete('media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');
        });

        // Design: Admin only
        Route::middleware('ability:design')->group(function () {
            Route::get('design', [DesignController::class, 'edit'])->name('design.edit');
            Route::put('design', [DesignController::class, 'update'])->name('design.update');
            Route::match(['post', 'put'], 'design/preview', [DesignController::class, 'preview'])->name('design.preview');
            Route::post('design/reset', [DesignController::class, 'reset'])->name('design.reset');

        });

        // Site settings, tracking and integrations: Admin only
        Route::middleware('ability:settings')->group(function () {
            Route::get('trust', [TrustController::class, 'edit'])->name('trust.edit');
            Route::put('trust', [TrustController::class, 'update'])->name('trust.update');

            Route::get('ghl', [GhlController::class, 'edit'])->name('ghl.edit');
            Route::put('ghl', [GhlController::class, 'update'])->name('ghl.update');
            Route::post('ghl/test', [GhlController::class, 'test'])->middleware('throttle:10,1')->name('ghl.test');
            Route::post('ghl/fields', [GhlController::class, 'createFields'])->middleware('throttle:10,1')->name('ghl.fields');

            Route::get('sheets', [SheetsController::class, 'edit'])->name('sheets.edit');
            Route::put('sheets', [SheetsController::class, 'update'])->name('sheets.update');
            Route::post('sheets/test', [SheetsController::class, 'test'])->middleware('throttle:10,1')->name('sheets.test');

            Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
            Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

        });

        // Admin accounts and roles: Admin only
        Route::middleware('ability:users')->group(function () {
            Route::get('security', [SecurityController::class, 'edit'])->name('security.edit');
            Route::put('security', [SecurityController::class, 'update'])->name('security.update');
            Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
            Route::get('users/create', [AdminUserController::class, 'create'])->name('users.create');
            Route::post('users', [AdminUserController::class, 'store'])->name('users.store');
            Route::get('users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
            Route::put('users/{user}', [AdminUserController::class, 'update'])->name('users.update');
            Route::delete('users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        });
    });
});
