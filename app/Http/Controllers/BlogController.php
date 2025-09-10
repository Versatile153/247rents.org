<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Display the specified blog post.
     */
    public function show($id)
    {
        $blog = Blog::findOrFail($id); // 404 if not found

        return view('blog.show', compact('blog'));
    }
}
