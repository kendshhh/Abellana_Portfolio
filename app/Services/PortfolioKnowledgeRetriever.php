<?php

namespace App\Services;

use App\Models\Education;
use App\Models\Experience;
use App\Models\Home;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class PortfolioKnowledgeRetriever
{
    private const STOP_WORDS = [
        'a', 'an', 'and', 'are', 'about', 'can', 'did', 'do', 'does', 'for', 'from',
        'how', 'i', 'in', 'is', 'it', 'me', 'of', 'on', 'or', 'she', 'tell', 'that',
        'the', 'this', 'to', 'was', 'what', 'when', 'where', 'which', 'who', 'with',
    ];

    /** @return array<int, array{type: string, title: string, content: string, score: float}> */
    public function retrieve(string $question, int $limit = 5): array
    {
        $terms = $this->terms($question);

        if ($terms === []) {
            return [];
        }

        return $this->documents()
            ->map(function (array $document) use ($terms, $question): array {
                $searchable = Str::lower($document['title'].' '.$document['content']);
                $score = 0.0;

                foreach ($terms as $term) {
                    if (Str::contains($searchable, $term)) {
                        $score += 1.0 + min(substr_count($searchable, $term) - 1, 3) * 0.15;
                    }
                }

                $phrase = Str::lower(trim($question));

                if (mb_strlen($phrase) >= 4 && Str::contains($searchable, $phrase)) {
                    $score += 2.0;
                }

                $document['score'] = $score;

                return $document;
            })
            ->filter(fn (array $document): bool => $document['score'] > 0)
            ->sortByDesc('score')
            ->take(max(1, min($limit, 8)))
            ->values()
            ->all();
    }

    /** @return Collection<int, array{type: string, title: string, content: string}> */
    private function documents(): Collection
    {
        $documents = collect();

        if ($profile = Home::query()->first()) {
            $documents->push($this->document('profile', 'Profile', [
                $profile->full_name,
                $profile->title,
                $profile->bio,
                $profile->location,
            ]));
        }

        foreach (Project::query()->get() as $project) {
            $documents->push($this->document('project', (string) $project->title, [
                $project->description,
                $project->tech_stack,
                $project->year,
            ]));
        }

        foreach (Experience::query()->get() as $experience) {
            $documents->push($this->document('experience', (string) $experience->role, [
                $experience->organization,
                $experience->description,
                $experience->year,
            ]));
        }

        foreach (Education::query()->get() as $education) {
            $documents->push($this->document('education', (string) $education->degree, [
                $education->field_of_study,
                $education->institution,
                $education->start_year,
                $education->end_year,
                $education->grade,
                $education->description,
            ]));
        }

        foreach (Skill::query()->get() as $skill) {
            $documents->push($this->document('skill', (string) $skill->name, [
                $skill->category,
                $skill->level,
                $skill->percent === null ? null : $skill->percent.' percent',
            ]));
        }

        return $documents->filter(fn (array $document): bool => trim($document['content']) !== '');
    }

    /** @param array<int, mixed> $parts
     *  @return array{type: string, title: string, content: string}
     */
    private function document(string $type, string $title, array $parts): array
    {
        return [
            'type' => $type,
            'title' => Str::limit(trim($title), 180),
            'content' => Str::limit(collect($parts)
                ->filter(fn ($part): bool => is_scalar($part) && trim((string) $part) !== '')
                ->map(fn ($part): string => trim((string) $part))
                ->implode('. '), 1200),
        ];
    }

    /** @return array<int, string> */
    private function terms(string $question): array
    {
        $normalized = Str::lower($question);
        $words = preg_split('/[^\pL\pN+#.]+/u', $normalized, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return collect($words)
            ->filter(fn (string $word): bool => mb_strlen($word) > 1 && ! in_array($word, self::STOP_WORDS, true))
            ->unique()
            ->values()
            ->all();
    }
}
