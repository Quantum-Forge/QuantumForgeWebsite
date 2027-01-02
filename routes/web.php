<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PortfolioController;

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AgentDiscoveryController;
use App\Http\Controllers\SitemapController;

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots']);
Route::get('/llms.txt', [AgentDiscoveryController::class, 'llmsTxt'])->name('llms');
Route::get('/.well-known/mcp/server-card.json', [AgentDiscoveryController::class, 'mcpServerCard']);
Route::match(['get', 'post'], '/mcp', [AgentDiscoveryController::class, 'mcp'])->name('mcp');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/mobile-app', 'section.blog.mobile_app')->name('section.blog.mobile_app');
Route::view('/web-app', 'section.blog.web_app')->name('section.blog.web_app');
Route::get('/articles', [ArticleController::class, 'index'])->name('articles');
Route::get('/articles/{article:slug}', [ArticleController::class, 'show'])->name('articles.details');
Route::view('/contact', 'contact')->name('contact');
Route::view('/terms', 'legal.terms')->name('terms');
Route::view('/privacy', 'legal.privacy')->name('privacy');
// Portfolio routes (DB-driven)
Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio');
Route::get('/portfolio/{portfolio:slug}', [PortfolioController::class, 'show'])->name('portfolio.details');
