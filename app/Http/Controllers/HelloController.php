<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;


class HelloController extends Controller
{
    public function posts()
    {
        $posts = Post::all();
        return view('welcome', compact('posts'));
    }
    //
}
