<?php

namespace App\Admin\Controllers;

use App\Models\Reservation;
use OpenAdmin\Admin\Controllers\AdminController;
use OpenAdmin\Admin\Grid;
use OpenAdmin\Admin\Form;
use OpenAdmin\Admin\Show;

class ReservationController extends AdminController
{
    protected function grid()
    {
        $grid = new Grid(new Reservation());

        $grid->column('id', __('ID'))->sortable();
        $grid->column('customer_name', __('Customer Name'))->sortable();
        $grid->column('email', __('Email'))->sortable();
        $grid->column('reservation_time', __('Reservation Time'))->sortable();
        $grid->column('guest_count', __('Guest Count'))->sortable();
        $grid->column('special_request', __('Special Request'));

        return $grid;
    }

    protected function detail($id)
    {
        $show = new Show(Reservation::findOrFail($id));

        $show->field('id', __('ID'));
        $show->field('customer_name', __('Customer Name'));
        $show->field('email', __('Email'));
        $show->field('reservation_time', __('Reservation Time'));
        $show->field('guest_count', __('Guest Count'));
        $show->field('special_request', __('Special Request'));

        return $show;
    }

    protected function form()
    {
        $form = new Form(new Reservation());

        $form->text('customer_name', __('Customer Name'))->required();
        $form->email('email', __('Email'));
        $form->datetime('reservation_time', __('Reservation Time'))->required();
        $form->number('guest_count', __('Guest Count'))->required();
        $form->textarea('special_request', __('Special Request'));

        return $form;
    }
}
