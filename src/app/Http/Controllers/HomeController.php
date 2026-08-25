<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ContactRequest;

class HomeController extends Controller
{
    public function index()
    {
        return view('top');
    }

    public function profile()
    {
        return view('profile');
    }
    
    public function products()
    {
        return view('products');
    }

    public function contact()
    {
        return view('contact');
    }

    public function contactConfirm(ContactRequest $request)
    {
    
        return view('contact_confirm');
    }
}
