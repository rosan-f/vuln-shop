<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    protected $except = [
        '/transfer',
        '/api/*',
        '/webhook',
        '/tools/*',
        '/upload',
        '/posts/*/comment',
        '/register',
        '/login',
        '/forgot-password',
        '/admin/*',
        '/orders',
        '/profile/*',
    ];
}
