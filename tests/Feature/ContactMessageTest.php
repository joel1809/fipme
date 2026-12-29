<?php

namespace Tests\Feature;

use App\Enums\ContactSubject;
use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
    }

    public function test_a_message_is_stored_and_sent_to_the_secretariat(): void
    {
        $this->from(route('contact.create'))
            ->post(route('contact.store'), $this->validData())
            ->assertRedirect(route('contact.create').'#formulaire')
            ->assertSessionHas('status');

        $this->assertDatabaseHas('contact_messages', ['email' => 'awa@example.com', 'subject' => 'renseignement']);
        Mail::assertSent(ContactMessageReceived::class, fn (ContactMessageReceived $mail): bool => $mail->hasTo('secretariat@fipme.ci') && $mail->hasReplyTo('awa@example.com'));
    }

    public function test_a_mail_failure_does_not_lose_the_message(): void
    {
        Mail::shouldReceive('to')->andThrow(new RuntimeException('SMTP indisponible'));

        $this->post(route('contact.store'), $this->validData())->assertSessionHas('status');

        $this->assertDatabaseCount('contact_messages', 1);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    #[DataProvider('invalidData')]
    public function test_invalid_data_is_rejected(array $overrides, string $field): void
    {
        $this->post(route('contact.store'), [...$this->validData(), ...$overrides])->assertSessionHasErrors($field);

        $this->assertDatabaseCount('contact_messages', 0);
        Mail::assertNothingSent();
    }

    /**
     * @return array<string, array{array<string, mixed>, string}>
     */
    public static function invalidData(): array
    {
        return [
            'unknown subject' => [['subject' => 'autre'], 'subject'],
            'missing name' => [['name' => ''], 'name'],
            'invalid email' => [['email' => 'awa'], 'email'],
            'invalid phone' => [['phone' => 'appelez-moi'], 'phone'],
            'short message' => [['message' => 'Bonjour'], 'message'],
            'filled honeypot' => [['website' => 'https://spam.test'], 'website'],
            'association without a name' => [['subject' => 'adhesion-association', 'organization' => ''], 'organization'],
            'company without a name' => [['subject' => 'adhesion-entreprise', 'organization' => ''], 'organization'],
        ];
    }

    public function test_submissions_are_rate_limited(): void
    {
        foreach (range(1, 5) as $attempt) {
            $this->post(route('contact.store'), $this->validData())->assertRedirect();
        }

        $this->post(route('contact.store'), $this->validData())->assertTooManyRequests();
    }

    public function test_the_mail_escapes_the_sender_content(): void
    {
        $contactMessage = ContactMessage::factory()->create([
            'subject' => ContactSubject::Press,
            'message' => 'Bonjour <script>alert(1)</script>',
        ]);

        (new ContactMessageReceived($contactMessage))
            ->assertHasSubject('Presse et médias – '.$contactMessage->name)
            ->assertDontSeeInHtml('<script>alert(1)</script>', false);
    }

    /**
     * @return array<string, string>
     */
    private function validData(): array
    {
        return [
            'subject' => 'renseignement',
            'name' => 'Awa Koné',
            'email' => 'awa@example.com',
            'phone' => '+225 07 00 00 00 00',
            'message' => 'Je souhaite connaître vos prochaines formations.',
        ];
    }
}
