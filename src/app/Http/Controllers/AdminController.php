<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use App\Models\Contact;

class AdminController extends Controller
{
    public function showAdminLoginForm()
    {
        return view('admin.ad_login');
    }

    public function adminLogin(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (auth()->guard('admin')->attempt($credentials)) {
            return redirect()->route('admin.top');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function showAdminTop()
    {
        $contacts = Contact::all();
        return view('admin.ad_top', compact('contacts'));
    }
}
