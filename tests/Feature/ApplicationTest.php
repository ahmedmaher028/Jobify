<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_apply_with_a_cv(): void
    {
        Storage::fake('public');

        $owner = User::factory()->create();
        $applicant = User::factory()->create();
        $listing = Listing::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($applicant)
            ->post("/listings/{$listing->id}/applications", [
                'cv' => UploadedFile::fake()->create('resume.pdf', 120, 'application/pdf'),
                'cover_letter' => 'I would love to join your team.',
            ])
            ->assertRedirect('/applications');

        $application = Application::where('listing_id', $listing->id)
            ->where('user_id', $applicant->id)
            ->firstOrFail();

        $this->assertSame('pending', $application->status);
        $this->assertSame('I would love to join your team.', $application->cover_letter);
        Storage::disk('public')->assertExists($application->cv_path);

        $this->actingAs($applicant)
            ->get('/applications')
            ->assertOk()
            ->assertSee($listing->title)
            ->assertSee('Pending');
    }

    public function test_listing_owner_can_update_application_status(): void
    {
        Storage::fake('public');

        $owner = User::factory()->create();
        $applicant = User::factory()->create();
        $listing = Listing::factory()->create(['user_id' => $owner->id]);

        $cvPath = UploadedFile::fake()
            ->create('resume.pdf', 120, 'application/pdf')
            ->store('cvs', 'public');

        $application = Application::create([
            'listing_id' => $listing->id,
            'user_id' => $applicant->id,
            'cv_path' => $cvPath,
            'status' => 'pending',
        ]);

        $this->actingAs($owner)
            ->get("/listings/{$listing->id}/applications")
            ->assertOk()
            ->assertSee($applicant->name);

        $this->actingAs($owner)
            ->patch("/applications/{$application->id}/status", ['status' => 'interview'])
            ->assertRedirect();

        $this->assertDatabaseHas('applications', [
            'id' => $application->id,
            'status' => 'interview',
        ]);

        $this->actingAs($applicant)
            ->patch("/applications/{$application->id}/status", ['status' => 'rejected'])
            ->assertForbidden();
    }

    public function test_applicant_can_withdraw_application(): void
    {
        Storage::fake('public');

        $owner = User::factory()->create();
        $applicant = User::factory()->create();
        $listing = Listing::factory()->create(['user_id' => $owner->id]);

        $cvPath = UploadedFile::fake()
            ->create('resume.pdf', 120, 'application/pdf')
            ->store('cvs', 'public');

        $application = Application::create([
            'listing_id' => $listing->id,
            'user_id' => $applicant->id,
            'cv_path' => $cvPath,
            'status' => 'pending',
        ]);

        $this->actingAs($applicant)
            ->delete("/applications/{$application->id}")
            ->assertRedirect('/applications');

        $this->assertDatabaseMissing('applications', ['id' => $application->id]);
        Storage::disk('public')->assertMissing($cvPath);
    }
}
