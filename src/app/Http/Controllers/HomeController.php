<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ContactRequest;
use App\Models\Contact;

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
        $name = $request->name;
        $email = $request->email;
        $tel = $request->tel;
        $content = $request->content;

        return view('contact_confirm', compact('name', 'email', 'tel', 'content'));
    }

    public function contactComp(Request $request)
    {
        $name = $request->name;
        $email = $request->email;
        $tel = $request->tel;
        $content = $request->content;

        Contact::create([
            'name' => $name,
            'email' => $email,
            'tel' => $tel,
            'content' => $content,
        ]);

        return view('contact_comp');
    }
}
