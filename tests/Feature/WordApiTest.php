<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Word;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class WordApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_create_a_token_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'api@example.com',
            'password' => 'password',
        ]);

        $response = $this->postJson('/api/tokens', [
            'email' => $user->email,
            'password' => 'password',
            'device_name' => 'tests',
        ]);

        $response->assertOk()->assertJsonStructure(['token', 'user' => ['id', 'name', 'email']]);
    }

    public function test_word_api_requires_authentication(): void
    {
        $this->getJson('/api/words')->assertUnauthorized();
    }

    public function test_authenticated_users_can_crud_their_words_via_the_api(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $createResponse = $this->postJson('/api/words', [
            'text' => 'ephemeral',
        ]);

        $createResponse->assertCreated()->assertJsonPath('data.text', 'ephemeral');

        $wordId = $createResponse->json('data.id');

        $this->getJson('/api/words')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->getJson("/api/words/{$wordId}")
            ->assertOk()
            ->assertJsonPath('data.id', $wordId);

        $this->patchJson("/api/words/{$wordId}", [
            'text' => 'lasting',
        ])->assertOk()->assertJsonPath('data.text', 'lasting');

        $this->deleteJson("/api/words/{$wordId}")->assertNoContent();
    }

    public function test_users_can_not_access_other_users_words_via_the_api(): void
    {
        $user = User::factory()->create();
        $word = Word::factory()->create();

        Sanctum::actingAs($user);

        $this->getJson("/api/words/{$word->id}")->assertForbidden();
        $this->patchJson("/api/words/{$word->id}", ['text' => 'blocked'])->assertForbidden();
        $this->deleteJson("/api/words/{$word->id}")->assertForbidden();
    }
}
