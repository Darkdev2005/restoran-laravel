<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MenuItem;

class PublicMenuController extends Controller
{
    public function index()
    {
        $menuItems = MenuItem::all();
        return view('menu', compact('menuItems'));
    }
}
