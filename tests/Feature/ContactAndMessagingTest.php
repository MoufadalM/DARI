<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContactAndMessagingTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_requires_a_valid_moroccan_phone_number(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Samira Test',
            'email' => 'samira@example.test',
            'phone' => '+212 6 12 34 56 78',
            'role' => 'buyer',
            'password' => 'MotDePasse123!',
            'password_confirmation' => 'MotDePasse123!',
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'samira@example.test',
            'phone' => '+212612345678',
        ]);
    }

    public function test_invalid_moroccan_phone_number_is_rejected_at_registration(): void
    {
        $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Samira Test',
            'email' => 'invalid-phone@example.test',
            'phone' => '0612345',
            'role' => 'buyer',
            'password' => 'MotDePasse123!',
            'password_confirmation' => 'MotDePasse123!',
        ])->assertRedirect(route('register'))->assertSessionHasErrors('phone');

        $this->assertDatabaseMissing('users', ['email' => 'invalid-phone@example.test']);
    }

    public function test_profile_phone_and_avatar_update_are_reflected_on_the_public_property_page(): void
    {
        Storage::fake('public');
        $seller = User::factory()->create([
            'role' => 'seller',
            'phone' => '+212612345678',
        ]);
        $property = $this->createProperty($seller);

        $this->get(route('properties.show', $property))
            ->assertOk()
            ->assertSee('tel:+212612345678', false);

        $this->actingAs($seller)->put(route('profile.update'), [
            'name' => $seller->name,
            'phone' => '07 12 34 56 78',
            'avatar' => UploadedFile::fake()->createWithContent('profil.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/3WQAAAAASUVORK5CYII=')),
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $seller->id,
            'phone' => '+212712345678',
        ]);
        Storage::disk('public')->assertExists($seller->fresh()->avatar_path);

        $this->get(route('properties.show', $property))
            ->assertOk()
            ->assertSee('tel:+212712345678', false)
            ->assertSee('data-copy-phone="+212712345678"', false)
            ->assertDontSee('tel:+212612345678', false);
    }

    public function test_users_can_exchange_messages_once_per_property_and_nonparticipants_are_rejected(): void
    {
        $seller = User::factory()->create(['role' => 'seller', 'phone' => '+212612345678']);
        $buyer = User::factory()->create(['role' => 'buyer']);
        $outsider = User::factory()->create(['role' => 'buyer']);
        $property = $this->createProperty($seller);

        $this->actingAs($buyer)
            ->post(route('messages.start', $property))
            ->assertRedirect();
        $conversation = Conversation::query()->firstOrFail();

        $this->post(route('messages.start', $property))->assertRedirect(route('messages.show', $conversation));
        $this->assertDatabaseCount('conversations', 1);

        $this->postJson(route('messages.store', $conversation), [
            'body' => 'Bonjour, le bien est-il toujours disponible ?',
            'sender_id' => $seller->id,
        ])->assertCreated()
            ->assertJsonPath('message.is_mine', true);

        $message = Message::query()->firstOrFail();
        $this->assertSame($buyer->id, $message->sender_id);
        $this->assertSame(1, $seller->notifications()->count());

        $this->actingAs($seller)
            ->get(route('messages.show', $conversation))
            ->assertOk()
            ->assertSee('Bonjour, le bien est-il toujours disponible ?');
        $this->assertNotNull($message->fresh()->read_at);
        $this->assertNotNull($seller->notifications()->first()->read_at);

        $this->actingAs($outsider)
            ->get(route('messages.show', $conversation))
            ->assertForbidden();
        $this->postJson(route('messages.store', $conversation), ['body' => 'Message non autorisé'])
            ->assertForbidden();
    }

    public function test_message_polling_returns_new_messages_and_unread_count(): void
    {
        $seller = User::factory()->create(['role' => 'seller']);
        $buyer = User::factory()->create(['role' => 'buyer']);
        $property = $this->createProperty($seller);
        $conversation = Conversation::query()->create([
            'property_id' => $property->id,
            'buyer_id' => $buyer->id,
            'seller_id' => $seller->id,
        ]);

        $this->actingAs($buyer)
            ->postJson(route('messages.store', $conversation), ['body' => 'Puis-je visiter samedi ?'])
            ->assertCreated();

        $this->actingAs($seller)
            ->getJson(route('messages.updates', $conversation).'?after=0')
            ->assertOk()
            ->assertJsonPath('messages.0.body', 'Puis-je visiter samedi ?')
            ->assertJsonPath('messages.0.is_mine', false)
            ->assertJsonPath('unread_count', 0);

        $this->assertNotNull(Message::query()->firstOrFail()->fresh()->read_at);
    }

    public function test_a_seller_cannot_start_a_conversation_with_their_own_listing(): void
    {
        $seller = User::factory()->create(['role' => 'seller']);
        $property = $this->createProperty($seller);

        $this->actingAs($seller)
            ->post(route('messages.start', $property))
            ->assertForbidden();

        $this->assertDatabaseCount('conversations', 0);
    }

    private function createProperty(User $seller): Property
    {
        return Property::query()->create([
            'user_id' => $seller->id,
            'title' => 'Appartement lumineux à Rabat',
            'type' => 'apartment',
            'transaction' => 'sale',
            'city' => 'Rabat',
            'region' => 'Rabat-Salé-Kénitra',
            'address' => 'Agdal, Rabat',
            'price' => 1200000,
            'area' => 100,
            'description' => 'Appartement de test pour la messagerie.',
            'status' => 'available',
        ]);
    }
}
