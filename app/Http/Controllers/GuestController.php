<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Banner;
use App\Models\Client;
use App\Models\Company;
use App\Models\Message;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Strenght;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    function index()
    {
        $company = Company::first();
        $billboard = Banner::where('page', 'Home')->first();
        $strenghts = Strenght::take(4)->get();
        $recommendedProducts = Product::where('recommended', true)
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();
        $popularProducts = Product::orderBy('viewed', 'desc')
            ->take(6)
            ->get();
        $feedbacks = Client::take(6)->get();
        $reviews = Message::all();
        $clients = Client::all();
        $products = Product::orderBy('created_at', 'desc')->take(3)->get();
        $categories = ProductCategory::orderBy('created_at', 'asc')->take(9)->get();
        $articles = Article::orderBy('created_at', 'desc')->take(3)->get();
        return view('guests.home', compact('company', 'billboard', 'strenghts', 'clients', 'reviews', 'recommendedProducts', 'popularProducts', 'feedbacks', 'products', 'categories', 'articles'));
    }
    function products()
    {
        $company = Company::first();
        $products = Product::orderBy('created_at', 'desc')->paginate(15);
        return view('guests.products', compact('company', 'products'));
    }

    function articles()
    {
        $company = Company::first();
        $products = Product::orderBy('created_at', 'desc')->paginate(11);
        return view('guests.articles', compact('company', 'products'));
    }

    function about()
    {
        $company = Company::first();
        $products = Product::orderBy('created_at', 'desc')->take(3)->get();
        return view('guest.about', compact('company', 'products'));
    }

    function contact()
    {
        $company = Company::first();
        $products = Product::orderBy('created_at', 'desc')->take(3)->get();
        return view('guest.contact', compact('company', 'products'));
    }
}
