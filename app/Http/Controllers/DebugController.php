<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DebugController extends Controller
{
    public function index(Request $request)
    {
        $data = [
            'framework' => 'Laravel',
            'language' => 'PHP',
            'database' => 'MySQL',
        ];

        dd($data);
    }
}