<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RedirectController extends Controller
{
    /**
     * Open redirect - redirects to any URL without validation.
     */
    public function go(Request $request)
    {
        $url = $request->input('url', '/');
        return redirect($url);
    }
}
