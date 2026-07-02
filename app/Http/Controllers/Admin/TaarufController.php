<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class TaarufController extends Controller
{
    public function index()
    {
        return view('admin.taaruf.index');
    }
}
