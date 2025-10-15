<?php

use App\Http\Controllers\CarrinhoController;
use App\Http\Controllers\VendedorController;
use App\Http\Controllers\AlimentoController;
use Illuminate\Support\Facades\Route;

// Rota pública de listagem de alimentos (home)
Route::get('/', [AlimentoController::class, 'listarPublico'])->name('home');


Route::post('/carrinho/confirmar', [CarrinhoController::class, 'confirmarPagamento'])->name('carrinho.confirmar');


// Rotas de vendedor
Route::get('/vendedor/cadastrar', [VendedorController::class,'mostrarFormCadastro'])->name('vendedor.cadastrar');
Route::post('/vendedor/cadastrar', [VendedorController::class,'cadastrar']);

Route::get('/vendedor/login', [VendedorController::class,'mostrarFormLogin'])->name('vendedor.login');
Route::post('/vendedor/login', [VendedorController::class,'login']);

Route::post('/vendedor/logout', [VendedorController::class,'logout'])->name('vendedor.logout');

Route::get('/vendedor/painel', [VendedorController::class,'painel'])->name('painel.vendedor');

// Rotas de alimentos (vendedor)
Route::get('/alimentos/criar', [AlimentoController::class,'criar'])->name('alimentos.criar');
Route::post('/alimentos/armazenar', [AlimentoController::class,'armazenar'])->name('alimentos.armazenar');
Route::delete('/alimentos/{id}', [AlimentoController::class,'excluir'])->name('alimentos.excluir');


// Mostrar formulário de edição
Route::get('/vendedor/editar', [VendedorController::class, 'editar'])->name('vendedor.editar');

// Salvar alterações
Route::post('/vendedor/atualizar', [VendedorController::class, 'atualizar'])->name('vendedor.atualizar');



Route::middleware(['web'])->group(function () {
    // Rotas do carrinho (clientes sem login)
    Route::post('/carrinho/adicionar/{id}', [CarrinhoController::class,'adicionar'])->name('carrinho.adicionar');
    Route::get('/carrinho', [CarrinhoController::class,'ver'])->name('carrinho.ver');
    Route::get('/carrinho/remover/{id}', [CarrinhoController::class,'remover'])->name('carrinho.remover');
    Route::get('/carrinho/checkout', [CarrinhoController::class,'checkout'])->name('carrinho.checkout');
});
//});