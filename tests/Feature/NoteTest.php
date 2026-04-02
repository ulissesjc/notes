<?php

namespace Tests\Feature;

use App\Models\Note;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoteTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'email' => 'user1@gmail.com',
            'password' => 'easyPassword',
        ]);
    }

    public function test_user_authenticated_can_create_a_note()
    {
        $response = $this->actingAs($this->user)->post('/note/store', [
            'user_id' => $this->user,
            'title' => 'Título da nota',
            'text' => 'Texto da nota',
        ]);

        $response->assertSessionHas('success', 'Nota cadastrada com sucesso!');
        $response->assertRedirect('/');

        $this->assertDatabaseHas('notes', [
            'user_id' => $this->user->id,
            'title' => 'Título da nota',
            'text' => 'Texto da nota'
        ]);
    }

    public function test_user_not_authenticated_cannot_create_a_note()
    {
        $response = $this->post('/note/store', [
            'title' => 'Título da nota',
            'text' => 'Texto da nota'
        ]);

        $response->assertRedirect('/login');
    }

    public function test_user_cannot_create_note_with_empty_values()
    {
        $response = $this->actingAs($this->user)->post('/note/store', [
            'title' => '',
            'text' => ''
        ]);

        $response->assertSessionHasErrors(['title', 'text']);
    }

    public function test_user_cannot_create_note_with_short_title()
    {
        $response = $this->actingAs($this->user)->post('note/store', [
            'title' => 'ab', // menos de 3 caracteres
            'text' => 'Texto válido'
        ]);

        $response->assertSessionHasErrors('title');
    }

    public function test_user_cannot_create_note_with_long_title()
    {
        $response = $this->actingAs($this->user)->post('note/store', [
            'title' => str_repeat('a', 201), // mais de 200 caracteres
            'text' => 'Texto válido'
        ]);

        $response->assertSessionHasErrors('title');
    }

    public function test_user_cannot_create_note_with_short_text()
    {
        $response = $this->actingAs($this->user)->post('note/store', [
            'title' => 'Título válido',
            'text' => 'ab' // menos de 3 caracteres
        ]);

        $response->assertSessionHasErrors('text');
    }

    public function test_user_cannot_create_note_with_long_text()
    {
        $response = $this->actingAs($this->user)->post('note/store', [
            'title' => 'Título válido',
            'text' => str_repeat('a', 3001) // mais de 3000 caracteres
        ]);

        $response->assertSessionHasErrors('text');
    }

    public function test_user_can_view_home_with_no_notes()
    {
        $response = $this->actingAs($this->user)->get('/');

        $response->assertStatus(200);
        $response->assertSee('Você não possui notas disponíveis!');
    }

    public function test_user_can_view_home_with_notes()
    {
        $notes = Note::factory()->count(5)->create(['user_id' => $this->user->id]);

        $response = $this->actingAs($this->user)->get('/');

        $response->assertStatus(200);
        $response->assertSee($notes->first()->title);
    }

    public function test_user_can_only_see_their_own_notes()
    {
        $otherUser = User::factory()->create();

        Note::factory()->create(['user_id' => $this->user->id]);
        $otherNote = Note::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($this->user)->get('/');

        $response->assertStatus(200);
        $response->assertDontSee($otherNote->title);
    }

    public function test_user_can_edit_note()
    {
        $note = Note::factory()->create(['user_id' => $this->user->id]);

        $response = $this->actingAs($this->user)->put("/note/update/{$note->id}", [
            'title' => 'Título atualizado',
            'text' => 'Texto atualizado'
        ]);

        $response->assertSessionHas('success', 'Nota atualizada com sucesso!');
        $response->assertRedirect('/');

        $this->assertDatabaseHas('notes', [
            'id' => $note->id,
            'title' => 'Título atualizado',
            'text' => 'Texto atualizado'
        ]);
    }

    public function test_user_can_delete_note()
    {
        $note = Note::factory()->create(['user_id' => $this->user->id]);

        $response = $this->actingAs($this->user)->delete("/note/destroy/{$note->id}");

        $response->assertSessionHas('success', 'Nota removida com sucesso!');
        $response->assertRedirect('/');

        $this->assertDatabaseMissing('notes', ['id' => $note->id]);
    }

    public function test_user_cannot_update_note_with_empty_values()
    {
        $note = Note::factory()->create(['user_id' => $this->user->id]);

        $response = $this->actingAs($this->user)->put("/note/update/{$note->id}", [
            'title' => '',
            'text' => ''
        ]);

        $response->assertSessionHasErrors(['title', 'text']);
    }

        public function test_user_cannot_update_note_with_short_title()
    {
        $note = Note::factory()->create(['user_id' => $this->user->id]);

        $response = $this->actingAs($this->user)->put("note/update/{$note->id}", [
            'title' => 'ab', // menos de 3 caracteres
            'text' => 'Texto válido'
        ]);

        $response->assertSessionHasErrors('title');
    }

    public function test_user_cannot_update_note_with_long_title()
    {
        $note = Note::factory()->create(['user_id' => $this->user->id]);

        $response = $this->actingAs($this->user)->put("note/update/{$note->id}", [
            'title' => str_repeat('a', 201), // mais de 200 caracteres
            'text' => 'Texto válido'
        ]);

        $response->assertSessionHasErrors('title');
    }

    public function test_user_cannot_update_note_with_short_text()
    {
        $note = Note::factory()->create(['user_id' => $this->user->id]);

        $response = $this->actingAs($this->user)->put("note/update/{$note->id}", [
            'title' => 'Título válido',
            'text' => 'ab' // menos de 3 caracteres
        ]);

        $response->assertSessionHasErrors('text');
    }

    public function test_user_cannot_update_note_with_long_text()
    {
        $note = Note::factory()->create(['user_id' => $this->user->id]);

        $response = $this->actingAs($this->user)->put("note/update/{$note->id}", [
            'title' => 'Título válido',
            'text' => str_repeat('a', 3001) // mais de 3000 caracteres
        ]);

        $response->assertSessionHasErrors('text');
    }

        public function test_user_cannot_edit_another_users_note()
    {
        $otherUser = User::factory()->create();
        $note = Note::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($this->user)->put("note/update/{$note->id}", [
            'title' => 'Tentando editar',
            'text' => 'Texto malicioso'
        ]);

        $response->assertStatus(403);
    }

    public function test_user_cannot_delete_another_users_note()
    {
        $otherUser = User::factory()->create();
        $note = Note::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($this->user)->delete("note/destroy/{$note->id}");

        $response->assertStatus(403);
    }
}
