<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Skill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class PortfolioApiTest extends TestCase
{
    use RefreshDatabase;

    private string $adminToken;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminToken = 'test-admin-token-'.str_repeat('x', 48);

        config([
            'portfolio.admin_token' => $this->adminToken,
            'portfolio.mutations_enabled' => true,
            'database.default' => 'sqlite',
        ]);
    }

    public function test_portfolio_content_crud_requires_a_bearer_token_and_supports_create_read_update_and_delete(): void
    {
        $payload = [
            'title' => 'Attendance Tracking System',
            'description' => 'Attendance monitoring developed during OJT.',
            'tech_stack' => 'PHP, Laravel, MySQL',
            'year' => '2026',
        ];

        $this->postJson('/api/admin/projects', $payload)->assertUnauthorized();

        $created = $this->withToken($this->adminToken)
            ->postJson('/api/admin/projects', $payload)
            ->assertCreated()
            ->assertJsonPath('data.title', $payload['title'])
            ->json('data.id');

        $this->withToken($this->adminToken)
            ->getJson('/api/admin/projects/'.$created)
            ->assertOk()
            ->assertJsonPath('data.tech_stack', $payload['tech_stack']);

        $this->withToken($this->adminToken)
            ->patchJson('/api/admin/projects/'.$created, ['description' => 'Updated OJT project description.'])
            ->assertOk()
            ->assertJsonPath('data.description', 'Updated OJT project description.');

        $this->withToken($this->adminToken)
            ->deleteJson('/api/admin/projects/'.$created)
            ->assertNoContent();

        $this->assertDatabaseMissing('projects', ['id' => $created]);
    }

    public function test_skill_crud_rejects_case_variant_duplicates(): void
    {
        Skill::query()->create([
            'name' => 'Software Testing',
            'category' => 'technical',
            'level' => 'Proficient',
            'percent' => 76,
        ]);

        $this->withToken($this->adminToken)
            ->postJson('/api/admin/skills', [
                'name' => 'software testing',
                'category' => 'technical',
                'level' => 'Proficient',
                'percent' => 76,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('name');
    }

    public function test_rag_assistant_retrieves_portfolio_context_and_returns_sources(): void
    {
        config([
            'services.rag.api_key' => 'test-rag-key',
            'services.rag.endpoint' => 'https://api.openai.com/v1/chat/completions',
            'services.rag.model' => 'gpt-4o-mini',
        ]);

        Project::query()->create([
            'title' => 'Thrift Shop Inventory and Reservation Management System',
            'description' => 'A Laravel project with inventory and reservations.',
            'tech_stack' => 'PHP, Laravel, MySQL, Tailwind CSS',
            'year' => '2026',
        ]);

        Http::fake([
            'api.openai.com/*' => Http::response([
                'choices' => [[
                    'message' => ['content' => 'It is a Laravel inventory and reservation platform.'],
                ]],
            ]),
        ]);

        $this->postJson('/api/ask', ['question' => 'What Laravel project includes inventory?'])
            ->assertOk()
            ->assertJsonPath('answer', 'It is a Laravel inventory and reservation platform.')
            ->assertJsonPath('sources.0.type', 'project')
            ->assertJsonPath('sources.0.title', 'Thrift Shop Inventory and Reservation Management System');

        Http::assertSent(fn ($request): bool =>
            $request->hasHeader('Authorization', 'Bearer test-rag-key')
            && Str::contains($request['messages'][1]['content'], 'Thrift Shop Inventory')
        );
    }

    public function test_rag_endpoint_is_unavailable_without_a_provider_secret(): void
    {
        config(['services.rag.api_key' => null]);

        $this->postJson('/api/ask', ['question' => 'What did I build?'])
            ->assertServiceUnavailable();
    }
}
