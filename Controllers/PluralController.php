<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PluralController extends Controller
{
    public function index(Request $request)
    {
        $result = null;
        $count = (string) $request->input('count', '');

        if ($request->isMethod('post')) {
            $request->validate([
                'count' => 'required|integer|min:0',
            ]);

            $result = trans_choice('messages.student', (int) $count);
        }

        return view('plural', compact('count', 'result'));
    }
}
