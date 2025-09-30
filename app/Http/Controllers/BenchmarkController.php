<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Post;

class BenchmarkController extends Controller
{
    public function index()
    {
        return view('benchmark');
    }

    public function run(Request $request)
    {
        $keyword = $request->input('keyword','lorem');
        $withIndex = $request->input('with_index', true);

        // toggle index: nonaktifkan semua index (untuk demo)
        if (!$withIndex) {
            DB::statement('ALTER TABLE posts DISABLE KEYS'); 
        } else {
            DB::statement('ALTER TABLE posts ENABLE KEYS');
        }

        // hitung waktu eksekusi
        $start = microtime(true);
        $posts = Post::where('title','like',"%{$keyword}%")
                    ->orderBy('published_at','desc')
                    ->limit(20)
                    ->get();
        $time = round((microtime(true) - $start) * 1000, 2); // ms

        return response()->json([
            'count' => $posts->count(),
            'time_ms' => $time,
            'with_index' => $withIndex
        ]);
    }
}
