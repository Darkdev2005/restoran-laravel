<?php

namespace App\Admin\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MenuItem;
use OpenAdmin\Admin\Layout\Content;
use OpenAdmin\Admin\Controllers\AdminController;
use OpenAdmin\Admin\Form;
use OpenAdmin\Admin\Grid;
use OpenAdmin\Admin\Show;

class MenuController extends AdminController
{
    public function index(Content $content)
    {
        return $content
            ->title('Food Menu')
            ->description('Manage menu items')
            ->body($this->grid());
    }

    protected function grid()
    {
        $grid = new Grid(new MenuItem());

        $grid->column('id', __('ID'))->sortable();
        $grid->column('name', __('Name'))->sortable();
        $grid->column('category', __('Category'))->sortable();
        $grid->column('price', __('Price'))->sortable();
        $grid->column('image_url', __('Image'))->image();
        $grid->column('description', __('Description'));

        return $grid;
    }

    protected function form()
    {
        $form = new Form(new MenuItem());

        $form->text('name', __('Name'))->required();
        $form->select('category', __('Category'))
            ->options([
                'Breakfast' => 'Breakfast',
                'Lunch' => 'Lunch',
                'Dinner' => 'Dinner'
            ])
            ->required();
        $form->decimal('price', __('Price'))->required();
        $form->image('image_url', __('Image'))->required();
        $form->textarea('description', __('Description'));

        return $form;
    }

    protected function detail($id)
    {
        $show = new Show(MenuItem::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('name', __('Name'));
        $show->field('category', __('Category'));
        $show->field('price', __('Price'));
        $show->field('image_url', __('Image'));
        $show->field('description', __('Description'));

        return $show;
    }
}
