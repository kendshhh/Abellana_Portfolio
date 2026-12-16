<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Home;
use App\Models\Project;

class ProjectController extends Controller
{
    public function index() {
        // fetch and deduplicate by title (same content may have different ids)
        $projects = Project::all()->unique('title');
        $feedbackEmail = Home::value('email') ?: 'k.abellanaaa@gmail.com';

        return view('pages.projects', compact('projects', 'feedbackEmail'));
    }
}
