<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SlideController extends Controller
{
    public function index() {
        $slides = [
            ['title' => 'Slide 1', 'image' => 'bg1.png'],
            ['title' => 'Slide 2', 'image' => 'bg2.png'],
            // Thêm nhiều slide nếu cần
        ];
        
        return view('user.index', compact('slides'));
    }
}