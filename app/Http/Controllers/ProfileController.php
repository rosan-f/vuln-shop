<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * IDOR - Shows ANY user's profile without ownership check.
     */
    public function show($id)
    {
        $user = User::with('orders.product')->findOrFail($id);
        return view('profile.show', compact('user'));
    }

    /**
     * IDOR - Updates ANY user's profile without ownership check.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->update($request->only(['name', 'email']));
        return back()->with('success', 'Your profile has been updated.');
    }
}
