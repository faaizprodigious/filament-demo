<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $books = Book::with(['author', 'categories'])
                    ->orderBy('created_at', 'desc')
                    ->get();
        
        return view('welcome', compact('books'));
    }
}