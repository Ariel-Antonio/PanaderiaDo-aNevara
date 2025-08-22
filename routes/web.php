<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ResponsibleController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\RawMaterialController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductionController;
use App\Http\Controllers\InventoryController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::prefix('/profile')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('profile.index');
        Route::get('/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/update', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/destroy', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

    //rutas de posts de tipo resource

    Route::get('/suppliers/export', [SupplierController::class, 'export'])->name('suppliers.export');
    Route::get('/responsibles/export', [ResponsibleController::class, 'export'])->name('responsibles.export');
    Route::get('/recipes/export', [RecipeController::class, 'export'])->name('recipes.export');
    Route::get('/raw_materials/export', [RawMaterialController::class, 'export'])->name('raw_materials.export');
    Route::get('/ingredients/export', [IngredientController::class, 'export'])->name('ingredients.export');
    Route::get('/products/export', [ProductController::class, 'export'])->name('products.export');
    Route::get('/productions/export', [ProductionController::class, 'export'])->name('productions.export');
    Route::get('/inventories/export', [InventoryController::class, 'export'])->name('inventories.export');
    Route::resource('/suppliers', SupplierController::class);
    Route::resource('/responsibles', ResponsibleController::class);
    Route::resource('/recipes', RecipeController::class);
    Route::resource('/raw_materials', RawMaterialController::class);
    Route::resource('/ingredients', IngredientController::class);
    Route::resource('/products', ProductController::class);
    Route::resource('/productions', ProductionController::class);
    Route::resource('/inventories', InventoryController::class);

});

require __DIR__ . '/auth.php';
