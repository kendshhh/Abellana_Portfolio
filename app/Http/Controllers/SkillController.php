<?php

namespace App\Http\Controllers;

use App\Models\Skill;

class SkillController extends Controller
{
    public function index()
    {
        $skills = Skill::query()
            ->whereIn('category', ['soft', 'technical'])
            ->orderByDesc('percent')
            ->orderBy('name')
            ->get()
            ->unique(fn (Skill $skill) => strtolower(trim($skill->name)))
            ->values();

        $skillGroups = [
            [
                'category' => 'soft',
                'name' => 'Soft Skills',
                'description' => 'Collaboration, leadership, communication, and project coordination.',
                'skills' => $skills->where('category', 'soft')->values(),
            ],
            [
                'category' => 'technical',
                'name' => 'Tech Stack',
                'description' => 'Languages, frameworks, tools, and hands-on technical competencies.',
                'skills' => $skills->where('category', 'technical')->values(),
            ],
        ];

        return view('pages.skills', compact('skillGroups', 'skills'));
    }
}

