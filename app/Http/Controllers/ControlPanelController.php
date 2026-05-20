<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ControlPanelController extends Controller
{
    public function detail()
    {
        // Memanggil file: resources/views/control-panel-detail.blade.php
        return view('control-panel-detail');
    }
}