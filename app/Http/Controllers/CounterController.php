<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Counter;
use App\Events\CounterUpdated;

class CounterController extends Controller
{
    public function index()
    {
        $counter = Counter::firstOrCreate([], ['value' => 0]);
        return view('counter', ['count' => $counter->value]);
    }

    public function increment()
    {
        $counter = Counter::first();
        if (!$counter) {
            $counter = Counter::create(['value' => 0]);
        }

        $counter->increment('value');

        // Broadcast the updated count
        broadcast(new CounterUpdated($counter->value))->toOthers();

        return response()->json(['count' => $counter->value]);
    }
}
