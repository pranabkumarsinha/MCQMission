<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Slug;

class SitemapXmlController extends Controller
{
    public function sitemap() {
        $posts = Slug::all();
        return response()->view('sitemap', [
            'posts' => $posts
        ])->header('Content-Type', 'text/xml');
    }
}
