<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $products = \App\Models\Product::limit(6)->get();
        $posts = \App\Models\Post::with('user')->latest()->limit(3)->get();
        return view('home', compact('products', 'posts'));
    }

    public function guide()
    {
        return view('guide');
    }

    /**
     * Reflected XSS - renders user input without escaping.
     */
    public function greet(Request $request)
    {
        $name = $request->input('name', 'Guest');
        return view('greet', compact('name'));
    }

    /**
     * LFI / Directory Traversal - includes file from user input.
     * Can read /etc/passwd with ../../../../etc/passwd
     */
    public function loadPage(Request $request)
    {
        $file = $request->input('file', 'about');

        // VULNERABLE: Direct include with user-controlled path
        // Try the resources/pages directory first, but also allow absolute paths
        $path = resource_path("pages/$file");

        if (file_exists($path)) {
            ob_start();
            include($path);
            $content = ob_get_clean();
        } else {
            // Fallback: try including the raw file parameter (LFI)
            ob_start();
            @include($file);
            $content = ob_get_clean();

            if (empty($content)) {
                // Try reading file directly
                $content = @file_get_contents($file);
                if ($content === false) {
                    $content = "File not found: $file";
                }
            }
        }

        return view('pages.load', compact('content', 'file'));
    }
}
