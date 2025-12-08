<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    

public function showProfileSettings()
{
    $user = Auth::user(); // Authenticated user
    return view('profile-settings', compact('user'));
}

}
