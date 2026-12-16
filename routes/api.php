<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioAssistantController;
use App\Http\Controllers\PortfolioCrudController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/ask', PortfolioAssistantController::class)->middleware('throttle:6,1');

$resources = ['projects', 'skills', 'experiences', 'educations'];

Route::prefix('admin')->middleware('portfolio.admin')->group(function () use ($resources): void {
    foreach ($resources as $resource) {
        $routes = [
            ['GET', $resource, 'index'],
            ['POST', $resource, 'store'],
            ['GET', $resource.'/{id}', 'show'],
            ['PUT', $resource.'/{id}', 'update'],
            ['PATCH', $resource.'/{id}', 'update'],
            ['DELETE', $resource.'/{id}', 'destroy'],
        ];

        foreach ($routes as [$method, $uri, $action]) {
            Route::match([$method], $uri, [PortfolioCrudController::class, $action])
                ->defaults('resource', $resource);
        }
    }
});
