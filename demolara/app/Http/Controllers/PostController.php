<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    // Hiển thị form
    public function create()
    {
        return view('create');
    }

    // Kiểm tra dữ liệu khi nhấn Submit
    public function store(Request $request)
    {
        $messages = [
            'title.required' => 'Tiêu đề bắt buộc nhập',
            'title.max' => 'Tiêu đề không được vượt quá 255 ký tự',
            'description.required' => 'Nội dung mô tả bắt buộc nhập',
        ];

        $request->validate([
            'title' => 'required|max:255',
            'description' => 'required',
        ], $messages);

        return back()->with('success', 'Dữ liệu hợp lệ!');
    }
}