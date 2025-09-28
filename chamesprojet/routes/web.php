<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admincontroller;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\CommandeController;

Route::get('/welcome', function () {
    return view('welcome');
    
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware(['auth', 'role:admin'])->group(function () {
Route::get('/dashboardAdmin',[admincontroller::class,'Dashboard'])->name('admindash');
//categorie
Route::get('/categories',[CategorieController::class,'ListeCategory'])->name('categorieliste');
Route::post('/categorys/add',[CategorieController::class,'AddCategorys'])->name('addcategory');
Route::get('/delete/cat/{id}',[CategorieController::class,'Delete']);
Route::get('/update/{id}',[CategorieController::class,'updateform'])->name('categorieupdate');
Route::post('/categorie/update/{id}', [CategorieController::class, 'Update'])->name('categorie.update');



//produit
Route::get('/admin/produit',[ProduitController::class,'ListeProduit'])->name('Produitliste');
Route::post('/produit/add',[ProduitController::class,'AddProduit'])->name('addproduit');
Route::get('/delete/produit/{id}',[ProduitController::class,'Delete']);

Route::get('/updateproduit/{id}',[ProduitController::class,'updateform'])->name('produitupdate');
Route::post('/produit/update/{id}', [ProduitController::class, 'Update'])->name('produit.update');

//client
Route::get('/admin/client',[ClientController::class,'ListeClient'])->name('Clientliste');
Route::get('/delete/{id}',[ClientController::class,'Delete']);

Route::get('/commande',[CommandeController::class,'ListeCommande'])->name('listecommandes');
//service
Route::get('/adminservice',[ServiceController::class,'ListeService'])->name('serviceliste');
Route::post('/service/add',[ServiceController::class,'AddService'])->name('addservice');
Route::get('/delete/serv/{id}',[ServiceController::class,'Delete']);

});



Route::middleware(['auth', 'role:user'])->group(function () {
    //Route::get('/user/template',[UserController::class,'ListeProduit'])->name('template');
    Route::post('/client/order/store',[CommandeController::class,'store'])->name("store");
    Route::delete('/lignecommande/{id}',[CommandeController::class,'destroy'])->name("prod.destroy");
    Route::delete('/clear',[CommandeController::class,'clear'])->name("clear");
    Route::get('/commandes', [CommandeController::class, 'updateEtatCommande']);

    Route::get('/contact_n',[MessageController::class,'Liste'])->name('contactliste');
    Route::post('/contact/add',[MessageController::class,'AddMessage'])->name('addcontact');     


});
//page index
Route::get('/',[UserController::class,'Template'])->name('template');
Route::get('/products/{categoryId}',[UserController::class,'ListeProduit']);
Route::post('/products/filter',[UserController::class,'filterByName'])->name("filter");
Route::get('/detailsProduct/{id_produit}',[UserController::class,'detailProduct']);
Route::get('/contact',[UserController::class,'Contact']);
Route::get('/prod',[UserController::class,'produit']);
Route::get('/a-propos',[UserController::class,'propos']);
Route::get('/service',[UserController::class,'service']);
Route::get('/panier',[CommandeController::class,'cart'])->name("cart");
Route::get('/filter/price',[UserController::class,'filterByPrice'])->name("pricefilter");

require __DIR__.'/auth.php';
