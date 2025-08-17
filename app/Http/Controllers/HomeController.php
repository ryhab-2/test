<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\News;
use App\Models\Event;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $projects = Project::where('status', 'active')
            ->where('is_featured', true)
            ->limit(3)
            ->get();
            
        $news = News::where('is_published', true)
            ->where('is_featured', true)
            ->limit(3)
            ->get();
            
        $events = Event::where('status', 'scheduled')
            ->where('is_featured', true)
            ->limit(3)
            ->get();
            
        return view('home', compact('projects', 'news', 'events'));
    }
}
