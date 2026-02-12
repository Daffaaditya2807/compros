<?php

use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', [GuestController::class, 'index']);
Route::get('/produk', [GuestController::class, 'products']);
Route::get('/artikel', [GuestController::class, 'articles']);
Route::get('/tentang-kami', [GuestController::class, 'about'])->name('about');
Route::get('/kontak', [GuestController::class, 'contact']);

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/authenticate', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/', [CompanyController::class, 'index']);

    Route::get('/setting', [CompanyController::class, 'settingCompany']);
    Route::post('/setting/perusahaan/update', [CompanyController::class, 'storeCompany']);
    Route::get('/setting/setting-logo', [CompanyController::class, 'logo']);
    Route::post('/setting/setting-logo/update', [CompanyController::class, 'storeLogo']);
    Route::get('/setting/setting-akun', [CompanyController::class, 'account']);
    Route::post('/setting/setting-akun/update', [CompanyController::class, 'storeAccount']);
    Route::get('/setting/setting-sosmed', [CompanyController::class, 'sosmed']);
    Route::post('/setting/setting-sosmed/update', [CompanyController::class, 'storeSosmed']);

    Route::get('/banner', [BannerController::class, 'index']);
    Route::post('/banner/add', [BannerController::class, 'store'])->name('banner.store');
    Route::put('/banner/update/{id}', [BannerController::class, 'update'])->name('banner.update');

    Route::get('/keunggulan', [CompanyController::class, 'strenght'])->name('strenght.index');
    Route::get('/keunggulan/tambah', [CompanyController::class, 'addStrenght']);
    Route::post('/keunggulan/add', [CompanyController::class, 'storeStrenght'])->name('strenght.store');
    Route::get('/keunggulan/edit/{id}', [CompanyController::class, 'addStrenght']);
    Route::put('/keunggulan/update/{id}', [CompanyController::class, 'updateStrenght'])->name('strenght.update');
    Route::post('/keunggulan/delete/{id}', [CompanyController::class, 'deleteStrenght'])->name('strenght.delete');

    Route::get('/tim', [CompanyController::class, 'team']);
    Route::post('/tim/add', [CompanyController::class, 'storeTeam'])->name('team.store');
    Route::put('/tim/update/{id}', [CompanyController::class, 'updateTeam'])->name('team.update');
    Route::post('/tim/delete/{id}', [CompanyController::class, 'deleteTeam'])->name('team.delete');

    Route::get('/produk', [ProductController::class, 'index'])->name('produk.index');
    Route::get('/produk/tambah-produk', [ProductController::class, 'addProduct']);
    Route::post('/produk/tambah-produk/add', [ProductController::class, 'storeProduct']);
    Route::get('/produk/edit-produk/{id}', [ProductController::class, 'addProduct']);
    Route::put('/produk/edit-produk/update/{id}', [ProductController::class, 'updateProduct'])->name('product.update');
    Route::get('/get-sub-category-id/{id}', [ProductController::class, 'getSubCategory']);
    Route::put('/produk/update-recommended/{id}', [ProductController::class, 'updateRecommended']);
    Route::post('/produk/delete/{id}', [ProductController::class, 'deleteProduct']);

    Route::get('/produk/kategori', [ProductController::class, 'productCategory']);
    Route::post('/produk/kategori/add', [ProductController::class, 'storeProductCategory']);
    Route::put('/produk/kategori/update/{id}', [ProductController::class, 'updateProductCategory']);
    Route::post('/produk/kategori/delete/{id}', [ProductController::class, 'deleteProductCategory']);

    Route::get('/produk/sub-kategori', [ProductController::class, 'productSubCategory']);
    Route::post('/produk/sub-kategori/add', [ProductController::class, 'storeProductSubCategory']);
    Route::put('/produk/sub-kategori/update/{id}', [ProductController::class, 'updateProductSubCategory']);
    Route::post('/produk/sub-kategori/delete/{id}', [ProductController::class, 'deleteProductSubCategory']);

    Route::get('/produk/fitur/{product_id}', [ProductController::class, 'featureProduct']);
    Route::post('/produk/fitur/add', [ProductController::class, 'storeFeatureProduct']);
    Route::put('/produk/fitur/update/{id}', [ProductController::class, 'updateFeatureProduct']);
    Route::post('/produk/fitur/delete/{id}', [ProductController::class, 'deleteFeatureProduct']);

    Route::get('/produk/fitur/spesifikasi/{feature_id}', [ProductController::class, 'spesificationProduct']);
    Route::post('/produk/fitur/spesifikasi/add', [ProductController::class, 'storeSpecificationProduct']);
    Route::put('/produk/fitur/spesifikasi/update/{id}', [ProductController::class, 'updateSpecificationProduct']);
    Route::post('/produk/fitur/spesifikasi/delete/{id}', [ProductController::class, 'deleteSpecificationProduct']);

    Route::get('/produk/keunggulan/{id}', [ProductController::class, 'strenghtProduct']);
    Route::get('/produk/keunggulan/{id}/tambah', [ProductController::class, 'addStrengthProduct']);
    Route::post('/produk/keunggulan/add', [ProductController::class, 'storeStrenghtProduct']);
    Route::get('/produk/keunggulan/{id}/edit/{strength_id}', [ProductController::class, 'addStrengthProduct']);
    Route::put('/produk/keunggulan/update/{strength_id}', [ProductController::class, 'updateStrenghtProduct']);
    Route::post('/produk/keunggulan/delete/{strength_id}', [ProductController::class, 'deleteStrenghtProduct']);

    Route::get('/produk/galeri/{product_id}', [ProductController::class, 'galeriProduct']);
    Route::post('/produk/galeri/add', [ProductController::class, 'storePhotoProduct']);
    Route::post('/produk/galeri/delete/{id}', [ProductController::class, 'deletePhotoProduct']);

    Route::get('/klien', [ClientController::class, 'index'])->name('client.index');
    Route::post('/klien/add', [ClientController::class, 'store']);
    Route::put('/klien/update/{id}', [ClientController::class, 'update']);
    Route::post('/klien/delete/{id}', [ClientController::class, 'delete']);

    Route::get('/portofolio', [PortfolioController::class, 'index'])->name('portfolio.index');
    Route::get('/portofolio/tambah-portofolio', [PortfolioController::class, 'addPortfolio']);
    Route::post('/portofolio/tambah-portofolio/add', [PortfolioController::class, 'storePortfolio']);
    Route::get('/portofolio/edit-portofolio/{id}', [PortfolioController::class, 'addPortfolio']);
    Route::put('/portofolio/edit-portofolio/update/{id}', [PortfolioController::class, 'updatePortfolio']);
    Route::post('/portofolio/delete/{id}', [PortfolioController::class, 'deletePortfolio']);

    Route::get('/portofolio/klien/{portfolio_id}', [PortfolioController::class, 'clientPortfolio']);
    Route::post('/portofolio/klien/add', [PortfolioController::class, 'storeClientPortfolio']);
    Route::put('/portofolio/klien/update/{id}', [PortfolioController::class, 'updateClientPortfolio']);
    Route::post('/portofolio/klien/delete/{id}', [PortfolioController::class, 'deleteClientPortfolio']);

    Route::get('/portofolio/keunggulan/{id}', [PortfolioController::class, 'strenghtPortfolio']);
    Route::get('/portofolio/keunggulan/{id}/tambah', [PortfolioController::class, 'addStrengthPortfolio']);
    Route::post('/portofolio/keunggulan/add', [PortfolioController::class, 'storeStrenghtPortfolio']);
    Route::get('/portofolio/keunggulan/{id}/edit/{strength_id}', [PortfolioController::class, 'addStrengthPortfolio']);
    Route::put('/portofolio/keunggulan/update/{id}', [PortfolioController::class, 'updateStrenghtPortfolio']);
    Route::post('/portofolio/keunggulan/delete/{id}', [PortfolioController::class, 'deleteStrenghtPortfolio']);

    Route::get('/portofolio/galeri/{portfolio_id}', [PortfolioController::class, 'galeriPortfolio']);
    Route::post('/portofolio/galeri/add', [PortfolioController::class, 'storePhotoPortfolio']);
    Route::post('/portofolio/galeri/delete/{id}', [PortfolioController::class, 'deletePhotoPortfolio']);

    Route::get('/artikel', [ArtikelController::class, 'index'])->name('article.index');
    Route::get('/artikel/tambah-artikel', [ArtikelController::class, 'addArticle']);
    Route::post('/artikel/tambah-artikel/add', [ArtikelController::class, 'storeArticle']);
    Route::get('/artikel/edit-artikel/{id}', [ArtikelController::class, 'addArticle']);
    Route::put('/artikel/edit-artikel/update/{id}', [ArtikelController::class, 'updateArticle']);
    Route::put('/artikel/update-recommended/{id}', [ArtikelController::class, 'updateRecommended']);
    Route::post('/artikel/delete/{id}', [ArtikelController::class, 'deleteArticle']);

    Route::get('/artikel/tag/{id}', [ArtikelController::class, 'tagsArticle']);
    Route::post('/artikel/tag/add', [ArtikelController::class, 'storeTagArticle']);
    Route::post('/artikel/tag/delete/{id}', [ArtikelController::class, 'deleteTagArticle']);

    Route::get('/galeri', [GalleryController::class, 'index']);
    Route::post('/galeri/add', [GalleryController::class, 'storePhoto']);
    Route::post('/galeri/delete/{id}', [GalleryController::class, 'deletePhoto']);

    Route::get('/pesan', [CompanyController::class, 'message']);
});
