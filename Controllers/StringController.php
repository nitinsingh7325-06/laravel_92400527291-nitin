<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StringController extends Controller
{
    public function index(Request $request)
    {
        $results = null;
        $text = (string) $request->input('text', '');
        $search = (string) $request->input('search', '');

        if ($request->isMethod('post')) {
            $request->validate([
                'text' => 'required|string',
                'search' => 'nullable|string',
            ]);

            $results = [
                'lower' => Str::lower($text),
                'upper' => Str::upper($text),
                'ucfirst' => Str::ucfirst($text),
                'title' => Str::title($text),
                'limit' => Str::limit($text, 10),
                'contains' => $search !== '' ? (Str::contains($text, $search) ? 'Word found!' : 'Word not found!') : null,
                'random' => Str::random(10),
            ];
        }

        return view('strings', compact('text', 'search', 'results'));
    }
}
