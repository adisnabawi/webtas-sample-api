<?php

namespace Tests\Feature;

use App\Models\TimeIn;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    private function signIn(?User $user = null): array
    {
        $user ??= User::factory()->create();

        return [$user, $user->issueApiToken()];
    }

    public function test_landing_page_links_to_the_app_and_the_docs(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('/mobile/index.html')
            ->assertSee('/docs/api')
            ->assertSee(url('/api'));
    }

    public function test_landing_page_hides_docs_links_when_docs_are_disabled(): void
    {
        config(['scramble.public' => false]);

        $this->get('/')
            ->assertOk()
            ->assertSee('/mobile/index.html')
            ->assertDontSee('href="' . url('/docs/api') . '"', false);
    }

    public function test_login_returns_a_token_that_is_stored_hashed(): void
    {
        $user = User::factory()->create(['email' => 'staff@example.com']);

        $response = $this->postJson('/api/login', ['email' => 'staff@example.com', 'password' => 'password'])
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.hasCompleted', false)
            ->assertJsonMissingPath('data.password');

        $token = $response->json('data.token');

        $this->assertSame(64, strlen($token));
        $this->assertSame(hash('sha256', $token), $user->fresh()->token);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create(['email' => 'staff@example.com']);

        $this->postJson('/api/login', ['email' => 'staff@example.com', 'password' => 'wrong'])
            ->assertUnauthorized()
            ->assertJsonPath('status', 'failed');
    }

    public function test_protected_routes_reject_unknown_tokens(): void
    {
        $this->getJson('/api/profile/not-a-token')->assertUnauthorized();
    }

    public function test_profile_does_not_expose_the_token(): void
    {
        [$user, $token] = $this->signIn();

        $this->getJson("/api/profile/{$token}")
            ->assertOk()
            ->assertJsonPath('data.id', $user->id)
            ->assertJsonPath('data.fullname', $user->name)
            ->assertJsonMissingPath('data.token');
    }

    public function test_timein_records_time_in_then_time_out(): void
    {
        [$user, $token] = $this->signIn();
        $payload = ['latitude' => 3.24, 'longitude' => 101.71, 'place' => 'Office', 'type' => 2];

        $this->postJson("/api/timein/{$token}", $payload)
            ->assertOk()
            ->assertJsonPath('message', 'Masa masuk berjaya direkod');

        $this->postJson("/api/timein/{$token}", $payload)
            ->assertOk()
            ->assertJsonPath('message', 'Masa keluar berjaya direkod');

        $record = $user->timeIns()->sole();
        $this->assertNotNull($record->time_out);
        $this->assertSame('Office', $record->place_out);
    }

    public function test_history_lists_only_the_users_records(): void
    {
        [$user, $token] = $this->signIn();
        $other = User::factory()->create();

        foreach ([$user, $other] as $owner) {
            $owner->timeIns()->create(['time_in' => now(), 'date' => '2026-12-05', 'type' => 1]);
        }

        $this->getJson("/api/history/{$token}")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.date', '05/12/2026');
    }

    public function test_users_cannot_upload_images_to_other_users_records(): void
    {
        Storage::fake('public');
        [, $token] = $this->signIn();
        $foreign = TimeIn::query()->create([
            'user_id' => User::factory()->create()->id,
            'time_in' => now(),
            'date' => today()->toDateString(),
        ]);

        $this->postJson('/api/upload/image', [
            'token' => $token,
            'id' => $foreign->id,
            'image' => UploadedFile::fake()->image('photo.jpg'),
        ])->assertUnprocessable()->assertJsonValidationErrors('id');
    }

    public function test_users_can_upload_images_to_their_own_records(): void
    {
        Storage::fake('public');
        [$user, $token] = $this->signIn();
        $record = $user->timeIns()->create(['time_in' => now(), 'date' => today()->toDateString()]);

        $response = $this->postJson('/api/upload/image', [
            'token' => $token,
            'id' => $record->id,
            'image' => UploadedFile::fake()->image('photo.jpg'),
        ])->assertOk();

        Storage::disk('public')->assertExists('images/' . $response->json('data.name'));
    }

    public function test_attendance_handles_users_without_history(): void
    {
        [, $token] = $this->signIn();

        $this->getJson("/api/kedatangan/{$token}?type=2")
            ->assertOk()
            ->assertJsonPath('previous_history.time_out', null);
    }

    public function test_report_can_be_filtered_by_type(): void
    {
        [, $token] = $this->signIn();

        $this->getJson("/api/report/{$token}?type=3")
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.name', 'Maria Clara');
    }

    public function test_report_download_returns_a_pdf(): void
    {
        [, $token] = $this->signIn();

        $this->get("/api/report/download/{$token}")
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_bearer_routes_read_the_token_from_the_header(): void
    {
        [$user, $token] = $this->signIn();
        $headers = ['Authorization' => "Bearer {$token}"];

        $this->getJson('/api/profile', $headers)
            ->assertOk()
            ->assertJsonPath('data.id', $user->id);

        $this->postJson('/api/timein', ['type' => 2], $headers)
            ->assertOk()
            ->assertJsonPath('message', 'Masa masuk berjaya direkod');

        $this->getJson('/api/history?type=2&limit=1', $headers)
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->get('/api/report/download', $headers)
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $this->postJson('/api/logout', [], $headers)->assertOk();
        $this->getJson('/api/profile', $headers)->assertUnauthorized();
    }

    public function test_bearer_routes_reject_missing_or_unknown_tokens(): void
    {
        $this->getJson('/api/profile')->assertUnauthorized();
        $this->getJson('/api/history', ['Authorization' => 'Bearer nope'])->assertUnauthorized();
        $this->postJson('/api/timein')->assertUnauthorized();
    }

    public function test_logout_revokes_the_token(): void
    {
        [, $token] = $this->signIn();

        $this->getJson("/api/logout/{$token}")->assertOk();
        $this->getJson("/api/profile/{$token}")->assertUnauthorized();
    }

    public function test_places_rejects_malformed_locations(): void
    {
        [, $token] = $this->signIn();

        $this->getJson("/api/places?token={$token}&location=" . urlencode('1,2&key=x'))
            ->assertUnprocessable();
    }

    public function test_api_docs_can_be_disabled(): void
    {
        config(['scramble.public' => false]);

        $this->get('/docs/api')->assertForbidden();
    }

    public function test_api_docs_page_links_back_to_home(): void
    {
        $this->get('/docs/api')
            ->assertOk()
            ->assertSee('Back to home')
            ->assertSee('href="' . route('home') . '"', false);
    }

    public function test_api_docs_are_public_by_default(): void
    {
        $this->get('/docs/api.json')
            ->assertOk()
            ->assertJsonPath('info.title', 'WEBTAS API')
            ->assertJsonStructure(['paths' => ['/login', '/timein/{token}', '/upload/image']]);
    }
}
