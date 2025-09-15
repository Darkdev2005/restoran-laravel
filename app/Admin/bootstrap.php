<?php

use Illuminate\Routing\Router;
use OpenAdmin\Admin\Facades\Admin;   // ✅ Admin klassini to‘g‘ri import qilish
use App\Admin\Controllers\ReservationController; // Ensure this class exists in the specified namespace or create it if it doesn't exist
use App\Models\MenuItem;
use OpenAdmin\Admin\Grid;
use OpenAdmin\Admin\Form;
use OpenAdmin\Admin\Show;

Admin::registerModel(MenuItem::class, function (Grid $grid) {
    $grid->id('ID')->sortable();
    $grid->name('Name');
    $grid->description('Description');
    $grid->price('Price')->sortable();
    $grid->image_url('Image')->display(function ($url) {
        return "<img src='{$url}' width='50'>";
    });

    $grid->filter(function ($filter) {
        $filter->like('name', 'Name');
        $filter->between('price', 'Price');
    });
});

Admin::registerForm(MenuItem::class, function (Form $form) {
    $form->text('name', 'Name')->required();
    $form->textarea('description', 'Description');
    $form->decimal('price', 'Price')->required();
    $form->image('image_url', 'Image URL')->required();
});


/**
 * Open-admin - admin builder based on Laravel.
 * @author z-song <https://github.com/z-song>
 *
 * Bootstraper for Admin.
 *
 * Here you can remove builtin form field:
 * OpenAdmin\Admin\Form::forget(['map', 'editor']);
 *
 * Or extend custom form field:
 * OpenAdmin\Admin\Form::extend('php', PHPEditor::class);
 *
 * Or require js and css assets:
 * Admin::css('/packages/prettydocs/css/styles.css');
 * Admin::js('/packages/prettydocs/js/main.js');
 *
 */

OpenAdmin\Admin\Form::forget(['editor']);

Admin::routes(function (Router $router) {
    $router->resource('reservations', ReservationController::class);
});

Admin::routes(function (Router $router) {
    $router->resource('reservations', ReservationController::class);
});


