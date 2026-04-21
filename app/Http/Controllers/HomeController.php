<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Photo;

class HomeController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin' || $user->role === 'super_admin') {
            // Halaman admin / super admin
            return view('admin.home');
        }

        // Halaman user biasa
        $photos = Photo::latest()->take(4)->get();
        return view('user.home', compact('photos'));
    }
}
