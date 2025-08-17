<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::where('status', 'scheduled')
            ->orderBy('start_date')
            ->paginate(10);
            
        return view('events.index', compact('events'));
    }

    public function show($id)
    {
        $event = Event::where('id', $id)
            ->where('status', 'scheduled')
            ->firstOrFail();
            
        return view('events.show', compact('event'));
    }
}
