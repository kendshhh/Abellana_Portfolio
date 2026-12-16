<?php

namespace App\Http\Controllers;

use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PortfolioCrudController extends Controller
{
    /** @var array<string, class-string<Model>> */
    private const MODELS = [
        'projects' => Project::class,
        'skills' => Skill::class,
        'experiences' => Experience::class,
        'educations' => Education::class,
    ];

    /** @var array<string, array<string, array<int, mixed>>> */
    private const RULES = [
        'projects' => [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:10000'],
            'tech_stack' => ['required', 'string', 'max:1000'],
            'year' => ['required', 'string', 'max:10'],
            'image_url' => ['nullable', 'string', 'max:255'],
            'live_url' => ['nullable', 'url', 'max:255'],
        ],
        'skills' => [
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'in:soft,technical'],
            'level' => ['required', 'string', 'max:50'],
            'percent' => ['required', 'integer', 'between:0,100'],
        ],
        'experiences' => [
            'role' => ['required', 'string', 'max:255'],
            'organization' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:10000'],
            'year' => ['required', 'string', 'max:50'],
        ],
        'educations' => [
            'degree' => ['required', 'string', 'max:255'],
            'field_of_study' => ['nullable', 'string', 'max:255'],
            'institution' => ['required', 'string', 'max:255'],
            'start_year' => ['nullable', 'integer', 'between:1900,2100'],
            'end_year' => ['nullable', 'integer', 'between:1900,2100'],
            'grade' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:10000'],
            'sort_order' => ['nullable', 'integer', 'between:0,10000'],
        ],
    ];

    public function index(Request $request, string $resource): JsonResponse
    {
        $model = $this->modelFor($resource);

        return response()->json([
            'data' => $model::query()->orderByDesc('id')->paginate(50),
        ]);
    }

    public function store(Request $request, string $resource): JsonResponse
    {
        $model = $this->modelFor($resource);
        $values = $request->validate($this->rulesFor($resource));
        $this->ensureSkillNameIsUnique($resource, $values['name'] ?? null);

        return response()->json([
            'data' => $model::query()->create($values),
        ], 201);
    }

    public function show(Request $request, string $id, string $resource): JsonResponse
    {
        $model = $this->modelFor($resource);

        return response()->json([
            'data' => $model::query()->findOrFail((int) $id),
        ]);
    }

    public function update(Request $request, string $id, string $resource): JsonResponse
    {
        $model = $this->modelFor($resource);
        $record = $model::query()->findOrFail((int) $id);
        $values = $request->validate($this->rulesFor($resource, updating: true));

        if ($values === []) {
            throw ValidationException::withMessages([
                'data' => ['Provide at least one field to update.'],
            ]);
        }

        $this->ensureSkillNameIsUnique($resource, $values['name'] ?? null, (int) $id);
        $record->fill($values)->save();

        return response()->json(['data' => $record->refresh()]);
    }

    public function destroy(Request $request, string $id, string $resource): JsonResponse
    {
        $model = $this->modelFor($resource);
        $record = $model::query()->findOrFail((int) $id);
        $record->delete();

        return response()->json(null, 204);
    }

    /** @return class-string<Model> */
    private function modelFor(string $resource): string
    {
        abort_unless(isset(self::MODELS[$resource]), 404);

        return self::MODELS[$resource];
    }

    /** @return array<string, array<int, mixed>> */
    private function rulesFor(string $resource, bool $updating = false): array
    {
        abort_unless(isset(self::RULES[$resource]), 404);

        if (! $updating) {
            return self::RULES[$resource];
        }

        return collect(self::RULES[$resource])
            ->map(fn (array $rules): array => ['sometimes', ...$rules])
            ->all();
    }

    private function ensureSkillNameIsUnique(string $resource, ?string $name, ?int $ignoreId = null): void
    {
        if ($resource !== 'skills' || ! filled($name)) {
            return;
        }

        $query = Skill::query()->whereRaw('LOWER(name) = ?', [Str::lower(trim($name))]);

        if ($ignoreId !== null) {
            $query->whereKeyNot($ignoreId);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'name' => ['A skill with this name already exists.'],
            ]);
        }
    }
}
