<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;

class Tempcontroller extends Controller
{

   public function home(Request $request)
{
    $products = Product::latest()->paginate(10)->withQueryString();
    return view('adminket.home', compact('products'));
}
    public function profile()
    {
        return view("adminket/profile");
    }
    public function setting()
    {
        return view("adminket/setting");
    }
    public function invoice()
    {
        return view("adminket/invoice");
    }
    public function blank()
    {
        return view("adminket/blank");
    }
    public function signup()
    {
        return view("adminket/signup");
    }
    public function signin()
    {
        return view("adminket/signin");
    }
    public function alert()
    {
        return view("adminket/alert");
    }
    public function general()
    {
        return view("adminket/general");
    }
    public function grid()
    {
        return view("adminket/grid");
    }
    public function typo()
    {
        return view("adminket/typo");
    }
    public function button()
    {
        return view("adminket/button");
    }
    public function card()
    {
        return view("adminket/card");
    }
    public function icon()
    {
        return view("adminket/icon");
    }
    public function form()
    {
        return view("adminket/form");
    }
    public function chart()
    {
        return view("adminket/chart");
    }
    public function maps()
    {
        return view("adminket/maps");
    }
}
