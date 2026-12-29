<?php

namespace Tests\Feature\Admin;

use App\Enums\ContactMessageStatus;
use App\Enums\ContactSubject;
use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ContactMessageManagementTest extends TestCase
{
    use RefreshDatabase;

    private function signIn(): static
    {
        return $this->actingAs(User::factory()->create());
    }

    /**
     * @return array<string, array{array<string, string>, string}>
     */
    public static function filters(): array
    {
        return [
            'unread' => [['statut' => 'non-lu'], 'Awa'],
            'to handle' => [['statut' => 'lu'], 'Koffi'],
            'handled' => [['statut' => 'traite'], 'Mariam'],
            'subject' => [['objet' => 'presse'], 'Koffi'],
            'search' => [['q' => 'caravane'], 'Mariam'],
        ];
    }

    /**
     * @param  array<string, string>  $filter
     */
    #[DataProvider('filters')]
    public function test_the_list_can_be_filtered(array $filter, string $expectedName): void
    {
        ContactMessage::factory()->create(['name' => 'Awa']);
        ContactMessage::factory()->read()->create(['name' => 'Koffi', 'subject' => ContactSubject::Press]);
        ContactMessage::factory()->handled()->create(['name' => 'Mariam', 'message' => 'Une question sur la caravane.']);

        $this->signIn()->get(route('admin.messages.index', $filter))
            ->assertOk()
            ->assertViewHas('messages', fn ($messages): bool => $messages->pluck('name')->all() === [$expectedName]);
    }

    public function test_opening_a_message_marks_it_as_read(): void
    {
        $message = ContactMessage::factory()->create(['message' => 'Bonjour à tous.']);

        $this->signIn()->get(route('admin.messages.show', $message))->assertOk()->assertSee('Bonjour à tous.');

        $this->assertSame(ContactMessageStatus::Read, $message->fresh()->status());
    }

    public function test_reading_a_handled_message_keeps_it_handled(): void
    {
        $message = ContactMessage::factory()->handled()->create();

        $this->signIn()->get(route('admin.messages.show', $message))->assertOk();

        $this->assertSame(ContactMessageStatus::Handled, $message->fresh()->status());
    }

    #[DataProvider('statuses')]
    public function test_a_message_changes_status(ContactMessageStatus $status): void
    {
        $message = ContactMessage::factory()->read()->create();

        $this->signIn()->patch(route('admin.messages.update', $message), ['statut' => $status->value])
            ->assertRedirect(route('admin.messages.index'));

        $this->assertSame($status, $message->fresh()->status());
    }

    /**
     * @return array<string, array{ContactMessageStatus}>
     */
    public static function statuses(): array
    {
        return [
            'unread' => [ContactMessageStatus::Unread],
            'to handle' => [ContactMessageStatus::Read],
            'handled' => [ContactMessageStatus::Handled],
        ];
    }

    public function test_an_unknown_status_is_refused(): void
    {
        $message = ContactMessage::factory()->read()->create();

        $this->signIn()->patch(route('admin.messages.update', $message), ['statut' => 'archive'])->assertSessionHasErrors('statut');

        $this->assertSame(ContactMessageStatus::Read, $message->fresh()->status());
    }

    public function test_the_visitor_text_is_escaped(): void
    {
        $message = ContactMessage::factory()->create([
            'name' => '<script>alert("nom")</script>',
            'message' => '<img src=x onerror=alert(1)> Bonjour',
        ]);

        $this->signIn()->get(route('admin.messages.show', $message))
            ->assertOk()
            ->assertDontSee('<script>alert("nom")</script>', false)
            ->assertDontSee('<img src=x', false)
            ->assertSee('&lt;img src=x onerror=alert(1)&gt; Bonjour', false);
    }

    public function test_a_message_can_be_deleted(): void
    {
        $message = ContactMessage::factory()->create();

        $this->signIn()->delete(route('admin.messages.destroy', $message))->assertRedirect(route('admin.messages.index'));

        $this->assertModelMissing($message);
    }

    public function test_a_guest_cannot_read_or_delete_a_message(): void
    {
        $message = ContactMessage::factory()->create();

        $this->get(route('admin.messages.show', $message))->assertRedirect(route('login'));
        $this->delete(route('admin.messages.destroy', $message))->assertRedirect(route('login'));

        $this->assertModelExists($message);
        $this->assertNull($message->fresh()->read_at);
    }

    public function test_a_visitor_cannot_mark_their_own_message_as_handled(): void
    {
        $this->post(route('contact.store'), [
            'subject' => 'renseignement',
            'name' => 'Awa Koné',
            'email' => 'awa@example.com',
            'message' => 'Bonjour, comment adhérer ?',
            'read_at' => '2026-01-01',
            'handled_at' => '2026-01-01',
        ])->assertSessionHasNoErrors();

        $this->assertSame(ContactMessageStatus::Unread, ContactMessage::query()->sole()->status());
    }
}
