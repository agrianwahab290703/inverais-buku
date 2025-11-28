<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Book;
use App\Models\BookIn;
use App\Models\BookOut;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik dasar
        $totalCategories = Category::count();
        $totalBooks = Book::count();
        $totalBookIns = BookIn::count();
        $totalBookOuts = BookOut::count();

        // Kategori dengan buku terbanyak
        $categoriesWithMostBooks = Category::withCount('books')
            ->orderBy('books_count', 'desc')
            ->limit(5)
            ->get();

        // Buku Masuk terbaru
        $recentBookIns = BookIn::orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Buku Keluar terbaru
        $recentBookOuts = BookOut::orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'totalCategories',
            'totalBooks',
            'totalBookIns',
            'totalBookOuts',
            'categoriesWithMostBooks',
            'recentBookIns',
            'recentBookOuts'
        ));
    }
}
