<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Conversation;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(ValidateCsrfToken::class);
    }

    public function test_buyer_can_start_conversation_and_send_message(): void
    {
        [$buyer, $seller, $product] = $this->conversationUsers();

        $conversationId = $this->actingAs($buyer)
            ->postJson('/api/conversations', ['product_id' => $product->id])
            ->assertCreated()
            ->json('data.id');

        $this->actingAs($buyer)
            ->postJson("/api/conversations/{$conversationId}/messages", [
                'body' => 'Apakah barangnya masih tersedia?',
            ])
            ->assertCreated()
            ->assertJsonPath('data.body', 'Apakah barangnya masih tersedia?');

        $this->actingAs($seller)
            ->getJson("/api/conversations/{$conversationId}/messages")
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->assertNotNull(Conversation::find($conversationId)->messages()->first()->fresh()->read_at);
    }

    public function test_non_participant_cannot_access_conversation(): void
    {
        [$buyer, , $product] = $this->conversationUsers();
        $outsider = User::factory()->create();
        $conversationId = $this->actingAs($buyer)
            ->postJson('/api/conversations', ['product_id' => $product->id])
            ->json('data.id');

        $this->actingAs($outsider)
            ->getJson("/api/conversations/{$conversationId}")
            ->assertNotFound();
    }

    public function test_user_cannot_start_conversation_with_own_product(): void
    {
        $seller = User::factory()->create();
        $product = $this->productFor($seller);

        $this->actingAs($seller)
            ->postJson('/api/conversations', ['product_id' => $product->id])
            ->assertStatus(422)
            ->assertJsonValidationErrors('product_id');
    }

    public function test_conversation_list_includes_unread_count_and_messages_become_read_when_opened(): void
    {
        [$buyer, $seller, $product] = $this->conversationUsers();
        $conversationId = $this->actingAs($buyer)
            ->postJson('/api/conversations', ['product_id' => $product->id])
            ->assertCreated()
            ->json('data.id');

        $this->actingAs($seller)
            ->postJson("/api/conversations/{$conversationId}/messages", ['body' => 'Halo, barang masih ada.'])
            ->assertCreated();

        $this->actingAs($buyer)
            ->getJson('/api/conversations')
            ->assertOk()
            ->assertJsonPath('data.0.unread_count', 1);

        $this->actingAs($buyer)
            ->getJson("/api/conversations/{$conversationId}/messages")
            ->assertOk();

        $this->actingAs($buyer)
            ->getJson('/api/conversations')
            ->assertOk()
            ->assertJsonPath('data.0.unread_count', 0);
    }

    public function test_non_participant_cannot_list_messages_or_mark_them_read(): void
    {
        [$buyer, , $product] = $this->conversationUsers();
        $outsider = User::factory()->create();
        $conversationId = $this->actingAs($buyer)
            ->postJson('/api/conversations', ['product_id' => $product->id])
            ->assertCreated()
            ->json('data.id');
        $messageId = $this->actingAs($buyer)
            ->postJson("/api/conversations/{$conversationId}/messages", ['body' => 'Halo'])
            ->assertCreated()
            ->json('data.id');

        $this->actingAs($outsider)
            ->getJson("/api/conversations/{$conversationId}/messages")
            ->assertNotFound();
        $this->actingAs($outsider)
            ->patchJson("/api/messages/{$messageId}/read")
            ->assertNotFound();
    }

    public function test_message_body_cannot_be_empty_or_whitespace(): void
    {
        [$buyer, , $product] = $this->conversationUsers();
        $conversationId = $this->actingAs($buyer)
            ->postJson('/api/conversations', ['product_id' => $product->id])
            ->assertCreated()
            ->json('data.id');

        $this->actingAs($buyer)
            ->postJson("/api/conversations/{$conversationId}/messages", ['body' => '   '])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('body');
    }

    public function test_participant_can_mark_received_message_as_read(): void
    {
        [$buyer, $seller, $product] = $this->conversationUsers();
        $conversationId = $this->actingAs($buyer)
            ->postJson('/api/conversations', ['product_id' => $product->id])
            ->assertCreated()
            ->json('data.id');
        $messageId = $this->actingAs($buyer)
            ->postJson("/api/conversations/{$conversationId}/messages", ['body' => 'Halo'])
            ->assertCreated()
            ->json('data.id');

        $this->actingAs($seller)
            ->patchJson("/api/messages/{$messageId}/read")
            ->assertOk();

        $this->assertNotNull(\App\Models\Message::findOrFail($messageId)->read_at);
    }

    /** @return array{0: User, 1: User, 2: Product} */
    private function conversationUsers(): array
    {
        $buyer = User::factory()->create();
        $seller = User::factory()->create();

        return [$buyer, $seller, $this->productFor($seller)];
    }

    private function productFor(User $seller): Product
    {
        $category = Category::create(['name' => fake()->unique()->word()]);

        return Product::create([
            'seller_id' => $seller->id,
            'category_id' => $category->id,
            'title' => 'Buku Chat Test',
            'slug' => fake()->unique()->slug(),
            'price' => 50000,
            'stock' => 2,
            'condition' => 'bekas',
            'status' => 'aktif',
        ]);
    }
}
