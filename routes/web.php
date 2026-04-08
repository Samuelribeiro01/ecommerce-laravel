<?php

use App\Http\Controllers\Admin\AdminProdutosController;
use App\Http\Controllers\Admin\AdminClientesController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\WebsiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WebsiteController::class, 'home']);

Route::get('/produto', [WebsiteController::class, 'produto']);

Route::get('/carrinhho', [WebsiteController::class, 'carrinho']);

Route::get('/contato', [WebsiteController::class, 'contato']);

Route::get('/checkout', [WebsiteController::class, 'checkout']);

Route::get('/catalogo', [WebsiteController::class, 'catalogo']);

Route::ger('/termosdeuso', [WebsiteController::class, 'termosdeuso']);

Route::get('/admin', [AdminController::class, 'home')];
Route::get('admin/produtos'[AdminProdutosController::class, 'listar']);
Route::post('/admin/produtos/salvar', [AdminProdutosController::class, 'salvar']);
Route::get('/admin/produtos/excluir/{id}', [AdminProdutosController::class, 'excluir']);
Route::get('/admin/produtos/editar/{id}', [AdminProdutosController:class, 'editar']);

Route::get('admin/clientes', [AdminClientesController::class, 'listar']);
Route::get('admin/clientes/salvar', [AdminClientesController::class, 'salvar']);
Route::get('admin/clientes/excluir/{id}', [AdminClientesController::class, 'excluir']);