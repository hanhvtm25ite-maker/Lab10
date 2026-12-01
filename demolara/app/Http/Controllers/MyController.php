<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MyController extends Controller
{
    public function index()
    {
        $title = "Đây là tiêu đề";
        $description = "Đây là dòng mô tả";
        $copyright = "Học Web SDC";

        return view('test')->with([
            'title' => $title,
            'description' => $description,
            'copyright' => $copyright
        ]);
    }
}
