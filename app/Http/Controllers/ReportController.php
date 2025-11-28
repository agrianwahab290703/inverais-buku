<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Book;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function booksReport()
    {
        $categories = Category::withCount('books')->get();
        $books = Book::with('category')->get();

        // Statistik buku
        $totalBooks = Book::count();
        $availableBooks = Book::where('available_stock', '>', 0)->count();
        $unavailableBooks = Book::where('available_stock', 0)->count();
        $totalStock = Book::sum('stock');
        $totalAvailableStock = Book::sum('available_stock');

        return view('reports.books', compact(
            'categories',
            'books',
            'totalBooks',
            'availableBooks',
            'unavailableBooks',
            'totalStock',
            'totalAvailableStock'
        ));
    }
}
