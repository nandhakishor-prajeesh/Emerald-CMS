<?php

use App\Http\Controllers\frontend\FrontendController;
use App\Http\Controllers\backend\DashboardController;
use App\Http\Controllers\backend\ProductController;
use App\Http\Controllers\backend\CategoryController;
use App\Http\Controllers\backend\AboutPageController;
use App\Http\Controllers\backend\ContactPageController;
use App\Http\Controllers\backend\ProductsPageController;
use App\Http\Controllers\backend\SeoSettingController;
use App\Http\Controllers\backend\Auth\LoginController;
use Illuminate\Support\Facades\Route;

// Frontend routes (public)
Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/contact', [FrontendController::class, 'contactUs'])->name('contact');
Route::get('/about', [FrontendController::class, 'aboutUs'])->name('about');
Route::get('/faq', [FrontendController::class, 'faq'])->name('faq');
Route::get('/terms-and-conditions', [FrontendController::class, 'termsAndConditions'])->name('terms-and-conditions');

Route::get('/products', [App\Http\Controllers\frontend\ProductController::class, 'index'])->name('frontend.products.index');
Route::get('/products/{slug}', [App\Http\Controllers\frontend\ProductController::class, 'show'])->name('frontend.products.show');
Route::get('/enquiry/products', [App\Http\Controllers\frontend\ProductController::class, 'getProductsForEnquiry'])->name('enquiry.products');


// Guest routes (for non-authenticated users)
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [LoginController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/admin/login', [LoginController::class, 'login'])->name('admin.login.submit');
});

// Authenticated routes
Route::post('/admin/logout', [LoginController::class, 'logout'])->name('admin.logout');

// Admin routes (protected by admin middleware)
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function() {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('products')->name('products.')->group(function () {
 
        Route::get('/',                        [ProductController::class, 'index'])->name('index');
        Route::get('/table',                   [ProductController::class, 'table'])->name('table');
        Route::get('/{id}/edit',              [ProductController::class, 'editModal'])->name('edit');
    
        Route::post('/',                       [ProductController::class, 'store'])->name('store');
        Route::post('/{id}/update',           [ProductController::class, 'update'])->name('update');
        Route::post('/{id}/destroy',          [ProductController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/status',           [ProductController::class, 'updateStatus'])->name('status');
        Route::post('/image/{imageId}/delete', [ProductController::class, 'deleteImage'])->name('image.delete');
    
    });
    
});



// Admin Home Page Management Routes
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('home', [App\Http\Controllers\backend\HomePageController::class, 'index'])->name('home.index');
    
    // Hero Section
    Route::put('home/hero', [App\Http\Controllers\backend\HomePageController::class, 'updateHero'])->name('home.hero.update');
    Route::post('home/hero/slide', [App\Http\Controllers\backend\HomePageController::class, 'addHeroSlide'])->name('home.hero.slide.add');
    Route::delete('home/hero/slide/{index}', [App\Http\Controllers\backend\HomePageController::class, 'deleteHeroSlide'])->name('home.hero.slide.delete');
    Route::put('home/about', [App\Http\Controllers\backend\HomePageController::class, 'updateAbout'])->name('home.about.update');
    Route::put('home/products', [App\Http\Controllers\backend\HomePageController::class, 'updateProducts'])->name('home.products.update');
    Route::put('home/whychooseus', [App\Http\Controllers\backend\HomePageController::class, 'updateWhyChooseUs'])->name('home.whychooseus.update');
    Route::post('home/whychooseus/card', [App\Http\Controllers\backend\HomePageController::class, 'addWhyChooseUsCard'])->name('home.whychooseus.card.add');
    Route::delete('home/whychooseus/card/{index}', [App\Http\Controllers\backend\HomePageController::class, 'deleteWhyChooseUsCard'])->name('home.whychooseus.card.delete');
    
    // Testimonials Section
    Route::put('home/testimonials', [App\Http\Controllers\backend\HomePageController::class, 'updateTestimonials'])->name('home.testimonials.update');
    Route::post('home/testimonials', [App\Http\Controllers\backend\HomePageController::class, 'addTestimonial'])->name('home.testimonials.add');
    Route::delete('home/testimonials/{index}', [App\Http\Controllers\backend\HomePageController::class, 'deleteTestimonial'])->name('home.testimonials.delete');
    
    // FAQ Section
    Route::put('home/faq', [App\Http\Controllers\backend\HomePageController::class, 'updateFaq'])->name('home.faq.update');
    Route::post('home/faq', [App\Http\Controllers\backend\HomePageController::class, 'addFaqItem'])->name('home.faq.add');
    Route::delete('home/faq/{index}', [App\Http\Controllers\backend\HomePageController::class, 'deleteFaqItem'])->name('home.faq.delete');

    // Product Cards Section Routes
    Route::put('home/product-cards', [App\Http\Controllers\backend\HomePageController::class, 'updateProductCards'])->name('home.product-cards.update');
    Route::post('home/product-cards', [App\Http\Controllers\backend\HomePageController::class, 'addProductCard'])->name('home.product-cards.add');
    Route::delete('home/product-cards/{index}', [App\Http\Controllers\backend\HomePageController::class, 'deleteProductCard'])->name('home.product-cards.delete');
});
Route::prefix('admin/about')->name('admin.about.')->group(function () {
 
    // Dashboard
    Route::get('/',                                [AboutPageController::class, 'index'])->name('index');
 
    // Hero
    Route::post('/hero',                           [AboutPageController::class, 'updateHero'])->name('hero.update');
 
    // About (body section)
    Route::post('/about',                          [AboutPageController::class, 'updateAbout'])->name('about.update');
 
    // Core Values
    Route::post('/core-values',                    [AboutPageController::class, 'updateCoreValues'])->name('core_values.update');
    Route::post('/core-values/add',                [AboutPageController::class, 'addCoreValueCard'])->name('core_values.add');
    Route::delete('/core-values/{index}',          [AboutPageController::class, 'deleteCoreValueCard'])->name('core_values.delete');
 
    // Mission
    Route::post('/mission',                        [AboutPageController::class, 'updateMission'])->name('mission.update');
 
    // Expertise / Credentials
    Route::post('/expertise',                      [AboutPageController::class, 'updateExpertise'])->name('expertise.update');
    Route::post('/expertise/add',                  [AboutPageController::class, 'addExpertiseLogo'])->name('expertise.add');
    Route::delete('/expertise/{index}',            [AboutPageController::class, 'deleteExpertiseLogo'])->name('expertise.delete');
});

Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    
    // Contact Page Routes
    Route::prefix('contact')->group(function () {
        Route::get('/', [ContactPageController::class, 'index'])->name('admin.contact.index');
        
        // Hero
        Route::post('/hero', [ContactPageController::class, 'updateHero'])->name('admin.contact.hero.update');
        
        // Info Cards
        Route::post('/info', [ContactPageController::class, 'updateInfo'])->name('admin.contact.info.update');
        Route::post('/info/add', [ContactPageController::class, 'addInfoCard'])->name('admin.contact.info.add');
        Route::delete('/info/{index}', [ContactPageController::class, 'deleteInfoCard'])->name('admin.contact.info.delete');
        
        // Form
        Route::post('/form', [ContactPageController::class, 'updateForm'])->name('admin.contact.form.update');
        
        // Map
        Route::post('/map', [ContactPageController::class, 'updateMap'])->name('admin.contact.map.update');
        
    });
});


// Products Page Management Routes
// routes/web.php

// routes/web.php

Route::prefix('admin/products-page')->name('admin.products-page.')->middleware(['auth'])->group(function () {

    Route::get('/', [App\Http\Controllers\backend\ProductsPageController::class, 'index'])->name('index');
    
    // Hero Section
    Route::post('/hero', [App\Http\Controllers\backend\ProductsPageController::class, 'updateHero'])->name('hero.update');
    
    // Stats Section
    Route::post('/stats', [App\Http\Controllers\backend\ProductsPageController::class, 'updateStats'])->name('stats.update');
    Route::post('/stats/add', [App\Http\Controllers\backend\ProductsPageController::class, 'addStat'])->name('stats.add');
    Route::delete('/stats/delete/{index}', [App\Http\Controllers\backend\ProductsPageController::class, 'deleteStat'])->name('stats.delete');
    
    // ───────── METADATA (JSON) ─────────
    Route::post('/categories', [App\Http\Controllers\backend\ProductsPageController::class, 'updateCategoriesMetadata'])->name('categories.meta.update');
    Route::post('/categories/add', [App\Http\Controllers\backend\ProductsPageController::class, 'addCategoryMetadata'])->name('categories.meta.add');
    Route::delete('/categories/delete/{index}', [App\Http\Controllers\backend\ProductsPageController::class, 'deleteCategoryMetadata'])->name('categories.meta.delete');
    
    // ───────── DB CATEGORIES ─────────
    // Change the DB category delete route to a different path
    Route::delete('/categories/db/{id}', [ProductsPageController::class, 'deleteCategory'])->name('categories.db.delete');
    Route::put('/categories/db/{id}', [ProductsPageController::class, 'updateCategory'])->name('categories.db.update');
    Route::post('/categories/db/create', [ProductsPageController::class, 'createCategory'])->name('categories.db.create');
    Route::post('/categories/db/restore/{id}', [ProductsPageController::class, 'restoreCategory'])->name('categories.db.restore');
    
    // CTA Section
    Route::post('/cta', [App\Http\Controllers\backend\ProductsPageController::class, 'updateCta'])->name('cta.update');
});



// FAQ Page Routes
Route::prefix('admin/faq-page')->name('admin.faq-page.')->middleware(['auth'])->group(function () {
    Route::get('/', [App\Http\Controllers\backend\FaqPageController::class, 'index'])->name('index');
    
    // Hero Section
    Route::post('/hero', [App\Http\Controllers\backend\FaqPageController::class, 'updateHero'])->name('hero.update');
    
    // Stats Section
    Route::post('/stats', [App\Http\Controllers\backend\FaqPageController::class, 'updateStats'])->name('stats.update');
    
    // FAQ Items - Add this GET route for fetching single item
    Route::get('/items/{id}', [App\Http\Controllers\backend\FaqPageController::class, 'getFaqItem'])->name('items.get');
    
    // FAQ Items CRUD
    Route::post('/items/create', [App\Http\Controllers\backend\FaqPageController::class, 'createFaqItem'])->name('items.create');
    Route::put('/items/update/{id}', [App\Http\Controllers\backend\FaqPageController::class, 'updateFaqItem'])->name('items.update');
    Route::delete('/items/delete/{id}', [App\Http\Controllers\backend\FaqPageController::class, 'deleteFaqItem'])->name('items.delete');
    
    // CTA Section
    Route::post('/cta', [App\Http\Controllers\backend\FaqPageController::class, 'updateCta'])->name('cta.update');
});

// routes/web.php

// Terms & Conditions Page Routes
Route::prefix('admin/terms-page')->name('admin.terms-page.')->middleware(['auth'])->group(function () {
    Route::get('/', [App\Http\Controllers\backend\TermsPageController::class, 'index'])->name('index');
    
    // Hero Section
    Route::post('/hero', [App\Http\Controllers\backend\TermsPageController::class, 'updateHero'])->name('hero.update');
    
    // Intro Section
    Route::post('/intro', [App\Http\Controllers\backend\TermsPageController::class, 'updateIntro'])->name('intro.update');
    
    // Questions Card
    Route::post('/questions-card', [App\Http\Controllers\backend\TermsPageController::class, 'updateQuestionsCard'])->name('questions-card.update');
    
    // Commitment Card
    Route::post('/commitment-card', [App\Http\Controllers\backend\TermsPageController::class, 'updateCommitmentCard'])->name('commitment-card.update');
    
    // Terms Items
    Route::get('/items/{id}', [App\Http\Controllers\backend\TermsPageController::class, 'getTermsItem'])->name('items.get');
    Route::post('/items/create', [App\Http\Controllers\backend\TermsPageController::class, 'createTermsItem'])->name('items.create');
    Route::put('/items/update/{id}', [App\Http\Controllers\backend\TermsPageController::class, 'updateTermsItem'])->name('items.update');
    Route::delete('/items/delete/{id}', [App\Http\Controllers\backend\TermsPageController::class, 'deleteTermsItem'])->name('items.delete');
});

// routes/web.php

// Footer Management Routes
Route::prefix('admin/footer')->name('admin.footer.')->middleware(['auth'])->group(function () {
    Route::get('/', [App\Http\Controllers\backend\FooterController::class, 'index'])->name('index');
    
    // Quick Links
    Route::post('/quick-links', [App\Http\Controllers\backend\FooterController::class, 'updateQuickLinks'])->name('quick-links.update');
    Route::post('/quick-links/add', [App\Http\Controllers\backend\FooterController::class, 'addQuickLink'])->name('quick-links.add');
    Route::delete('/quick-links/delete/{index}', [App\Http\Controllers\backend\FooterController::class, 'deleteQuickLink'])->name('quick-links.delete');
    
    // Categories Links
    Route::post('/categories', [App\Http\Controllers\backend\FooterController::class, 'updateCategories'])->name('categories.update');
    Route::post('/categories/add', [App\Http\Controllers\backend\FooterController::class, 'addCategoryLink'])->name('categories.add');
    Route::delete('/categories/delete/{index}', [App\Http\Controllers\backend\FooterController::class, 'deleteCategoryLink'])->name('categories.delete');
    
    // Others Links
    Route::post('/others', [App\Http\Controllers\backend\FooterController::class, 'updateOthers'])->name('others.update');
    Route::post('/others/add', [App\Http\Controllers\backend\FooterController::class, 'addOtherLink'])->name('others.add');
    Route::delete('/others/delete/{index}', [App\Http\Controllers\backend\FooterController::class, 'deleteOtherLink'])->name('others.delete');
    
    // Contact Section
    Route::post('/contact', [App\Http\Controllers\backend\FooterController::class, 'updateContact'])->name('contact.update');
    
    // Copyright Section
    Route::post('/copyright', [App\Http\Controllers\backend\FooterController::class, 'updateCopyright'])->name('copyright.update');
    
    // Social Links
    Route::post('/social-links', [App\Http\Controllers\backend\FooterController::class, 'updateSocialLinks'])->name('social-links.update');
    Route::post('/social-links/add', [App\Http\Controllers\backend\FooterController::class, 'addSocialLink'])->name('social-links.add');
    Route::delete('/social-links/delete/{index}', [App\Http\Controllers\backend\FooterController::class, 'deleteSocialLink'])->name('social-links.delete');
    
    // Logo
    Route::post('/logo', [App\Http\Controllers\backend\FooterController::class, 'updateLogo'])->name('logo.update');
});


Route::get('admin/floating-buttons', [App\Http\Controllers\backend\FloatingButtonController::class, 'index'])->name('admin.floating-buttons.index');
Route::post('admin/floating-buttons', [App\Http\Controllers\backend\FloatingButtonController::class, 'update'])->name('admin.floating-buttons.update');

Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('seo', [SeoSettingController::class, 'index'])->name('admin.seo.index');
    Route::get('seo/{id}/edit', [SeoSettingController::class, 'edit'])->name('admin.seo.edit');
    Route::put('seo/{id}', [SeoSettingController::class, 'update'])->name('admin.seo.update');
});