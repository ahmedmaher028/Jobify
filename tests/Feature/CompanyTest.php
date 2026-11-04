<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanyTest extends TestCase
{
    use RefreshDatabase;

    public function test_companies_index_and_profile_pages_show_company_details(): void
    {
        $company = Company::create([
            'name' => 'Acme Corp',
            'slug' => 'acme-corp',
            'logo' => 'images/companies/acme.svg',
            'website' => 'https://www.acme.com',
            'location' => 'Boston, MA',
            'industry' => 'Software & Cloud',
            'description' => 'Acme builds developer tools.',
        ]);

        $listing = Listing::factory()->create([
            'user_id' => User::factory()->create()->id,
            'company_id' => $company->id,
            'company' => $company->name,
            'logo' => $company->logo,
        ]);

        $this->get('/companies')
            ->assertOk()
            ->assertSee('Acme Corp')
            ->assertSee('Software & Cloud')
            ->assertSee('/companies/acme-corp');

        $this->get('/companies/acme-corp')
            ->assertOk()
            ->assertSee('Acme Corp')
            ->assertSee('Acme builds developer tools.')
            ->assertSee($listing->title);

        $this->get("/listings/{$listing->id}")
            ->assertOk()
            ->assertSee('Acme Corp')
            ->assertSee('/companies/acme-corp');
    }

    public function test_creating_a_listing_links_or_creates_its_company_profile(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/listings', [
                'title' => 'Senior Laravel Developer',
                'company' => 'North IT Up',
                'location' => 'Remote',
                'website' => 'https://www.northitup.com',
                'email' => 'jobs@northitup.com',
                'tags' => 'Laravel, PHP',
                'description' => 'Build modern web applications.',
            ])
            ->assertRedirect('/');

        $company = Company::where('name', 'North IT Up')->firstOrFail();

        $this->assertSame('north-it-up', $company->slug);
        $this->assertDatabaseHas('listings', [
            'title' => 'Senior Laravel Developer',
            'company' => 'North IT Up',
            'company_id' => $company->id,
        ]);
    }
}
