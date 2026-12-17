<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Home;
use App\Models\Project;

class HomeController extends Controller
{
    public function index() {
        // only one profile record should drive the home page
        $profile = Home::first();
        $featuredProjects = Project::query()
            ->orderByRaw("CASE WHEN image_url IS NULL OR TRIM(image_url) = '' THEN 1 ELSE 0 END")
            ->orderByDesc('year')
            ->orderByDesc('id')
            ->get()
            ->unique('title')
            ->take(3)
            ->values();

        return view('pages.home', compact('profile', 'featuredProjects'));
    }
}
