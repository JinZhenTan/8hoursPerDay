<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Landing page after sign-in. Each role starts on its own overview;
 * module screens are linked from the role menu in layouts/app.
 */
class HomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return view('home', [
            'user'      => $user,
            'committee' => $user->committeeMembership(),
        ]);
    }
}
