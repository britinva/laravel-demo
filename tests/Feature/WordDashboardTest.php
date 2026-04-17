<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Word;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WordDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_the_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_authenticated_users_can_view_their_words_on_the_dashboard(): void
    {
        $user = User::factory()->create();
        $ownedWord = Word::factory()->for($user)->create(['text' => 'lexicon']);
        Word::factory()->create(['text' => 'outsider-term']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertOk();
        $response->assertSee($ownedWord->text);
        $response->assertDontSeeText('outsider-term');
    }

    public function test_authenticated_users_can_create_words(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/words', [
            'text' => 'serendipity',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('words', [
            'user_id' => $user->id,
            'text' => 'serendipity',
        ]);
    }

    public function test_word_text_is_required_when_creating_from_the_dashboard(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->from('/dashboard')->post('/words', [
            'text' => '',
        ]);

        $response->assertRedirect('/dashboard');
        $response->assertSessionHasErrors('text');
    }

    public function test_users_can_update_their_own_words(): void
    {
        $user = User::factory()->create();
        $word = Word::factory()->for($user)->create(['text' => 'sonder']);

        $response = $this->actingAs($user)->put("/words/{$word->id}", [
            'text' => 'sondering',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('words', [
            'id' => $word->id,
            'text' => 'sondering',
        ]);
    }

    public function test_users_can_not_edit_other_users_words(): void
    {
        $user = User::factory()->create();
        $word = Word::factory()->create();

        $this->actingAs($user)->get("/words/{$word->id}/edit")->assertForbidden();
        $this->actingAs($user)->put("/words/{$word->id}", [
            'text' => 'forbidden',
        ])->assertForbidden();
    }

    public function test_users_can_delete_their_own_words(): void
    {
        $user = User::factory()->create();
        $word = Word::factory()->for($user)->create();

        $response = $this->actingAs($user)->delete("/words/{$word->id}");

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseMissing('words', ['id' => $word->id]);
    }
}
