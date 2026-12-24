<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['jwt.secret' => str_repeat('test-secret-', 4)]);
    }

    // Sends the next request with this user's token
    private function asApiUser(User $user): static
    {
        return $this->withToken(auth('api')->login($user));
    }

    // Tests reuse one app instance, so clear the last request's token
    private function forgetToken(): void
    {
        $this->app['auth']->forgetGuards();
        JWTAuth::unsetToken();
    }

    public function test_home_page_loads(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_user_can_register_and_log_in(): void
    {
        $this->postJson('/api/v1/auth/register', [
            'name' => 'Tester',
            'email' => 'tester@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertCreated()->assertJsonStructure(['user' => ['id', 'name', 'email'], 'access_token'])
            ->assertJsonMissingPath('user.password');

        $this->postJson('/api/v1/auth/login', [
            'email' => 'tester@example.com',
            'password' => 'password123',
        ])->assertOk()->assertJsonStructure(['access_token', 'token_type', 'expires_in']);
    }

    public function test_protected_routes_reject_guests(): void
    {
        $this->getJson('/api/v1/auth/me')->assertUnauthorized();
        $this->postJson('/api/v1/posts', [])->assertUnauthorized();
    }

    public function test_token_can_be_refreshed(): void
    {
        $token = auth('api')->login(User::factory()->create());

        $new = $this->withToken($token)->postJson('/api/v1/auth/refresh')
            ->assertOk()->json('access_token');

        $this->assertNotSame($token, $new);
    }

    public function test_logout_invalidates_the_token(): void
    {
        $token = auth('api')->login(User::factory()->create());

        $this->withToken($token)->postJson('/api/v1/auth/logout')->assertOk();

        $this->forgetToken();
        $this->withToken($token)->getJson('/api/v1/auth/me')->assertUnauthorized();
    }

    public function test_post_creation_is_validated(): void
    {
        $this->asApiUser(User::factory()->create())
            ->postJson('/api/v1/posts', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'category_id', 'body', 'status']);
    }

    public function test_user_can_create_a_post(): void
    {
        $category = Category::factory()->create();

        $this->asApiUser(User::factory()->create())
            ->postJson('/api/v1/posts', [
                'title' => 'Hello',
                'category_id' => $category->id,
                'body' => 'World',
                'status' => 'published',
            ])->assertCreated()->assertJsonPath('data.title', 'Hello');
    }

    public function test_owner_can_update_and_delete_a_post(): void
    {
        $post = Post::factory()->create(['status' => 'published']);

        $this->asApiUser($post->user)
            ->patchJson("/api/v1/posts/{$post->id}", ['title' => 'Changed'])
            ->assertOk()->assertJsonPath('data.title', 'Changed');

        $this->deleteJson("/api/v1/posts/{$post->id}")->assertOk();
        $this->assertModelMissing($post);
    }

    public function test_user_cannot_change_another_users_post_or_comment(): void
    {
        $post = Post::factory()->create(['status' => 'published']);
        $comment = Comment::factory()->create(['post_id' => $post->id]);

        $this->asApiUser(User::factory()->create())
            ->patchJson("/api/v1/posts/{$post->id}", ['title' => 'Hijack'])
            ->assertForbidden();
        $this->deleteJson("/api/v1/posts/{$post->id}")->assertForbidden();
        $this->deleteJson("/api/v1/comments/{$comment->id}")->assertForbidden();
    }

    public function test_single_post_includes_its_comments(): void
    {
        $post = Post::factory()->create(['status' => 'published']);
        Comment::factory()->create(['post_id' => $post->id, 'body' => 'First!']);

        $this->getJson("/api/v1/posts/{$post->id}")
            ->assertOk()->assertJsonPath('data.comments.0.body', 'First!');
    }

    public function test_missing_post_returns_404(): void
    {
        $this->getJson('/api/v1/posts/999')->assertNotFound();
    }
}
