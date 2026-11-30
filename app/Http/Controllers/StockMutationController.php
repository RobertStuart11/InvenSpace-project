<?php

namespace App\Http\Controllers;

use App\Models\StockMutation;

class StockMutationController extends Controller
{
    public function index()
    {
        $mutations = StockMutation::with(['item', 'user'])->latest()->get();
        return view('stock-mutations.index', compact('mutations'));
    }
}
