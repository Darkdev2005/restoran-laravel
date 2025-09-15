<?php

use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route; // ✅ Route klassini to‘g‘ri import qilish
use OpenAdmin\Admin\Facades\Admin;   // ✅ Admin klassini to‘g‘ri import qilish

Admin::routes();

Route::group([
    'prefix'        => config('admin.route.prefix'),
    'namespace'     => config('admin.route.namespace'),
    'middleware'    => config('admin.route.middleware'),
    'as'            => config('admin.route.prefix') . '.',
], function (Router $router) {
    $router->get('/', 'HomeController@index')->name('home');
});
