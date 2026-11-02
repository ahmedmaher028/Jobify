<?php

namespace Database\Seeders;


use App\Models\Company;
use App\Models\User;
use App\Models\Listing;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(5)->create();

        $user = User::factory()->create([
            'name' => 'John Doe',
            'email' => 'john@gmail.com'
        ]);

        User::factory()->create([
            'name' => 'Jane Applicant',
            'email' => 'jane@gmail.com'
        ]);

        $companies = [
            [
                'name' => 'Acme Corp',
                'slug' => 'acme-corp',
                'logo' => 'images/companies/acme.svg',
                'website' => 'https://www.acme.com',
                'location' => 'Boston, MA',
                'industry' => 'Software & Cloud',
                'description' => 'Acme Corp builds developer tools and cloud platforms for fast-moving product teams.',
                'listing' => [
                    'title' => 'Full stack Laravel Developer',
                    'tags' => 'Laravel, Backend, API',
                ],
            ],
            [
                'name' => 'Stark Industries',
                'slug' => 'stark-industries',
                'logo' => 'images/companies/stark.svg',
                'website' => 'https://www.starkindustries.com',
                'location' => 'New York, NY',
                'industry' => 'AI & Robotics',
                'description' => 'Stark Industries engineers intelligent systems and next-generation robotics.',
                'listing' => [
                    'title' => 'Software Engineer',
                    'tags' => 'Backend, API, MySQL',
                ],
            ],
            [
                'name' => 'Wayne Enterprises',
                'slug' => 'wayne-enterprises',
                'logo' => 'images/companies/wayne.svg',
                'website' => 'https://www.wayneenterprises.com',
                'location' => 'Gotham, NY',
                'industry' => 'Fintech & Enterprise',
                'description' => 'Wayne Enterprises builds secure platforms for modern finance and logistics.',
                'listing' => [
                    'title' => 'Laravel/LAMP Stack Senior Developer',
                    'tags' => 'Laravel, Frontend, MySQL',
                ],
            ],
            [
                'name' => 'Skynet Systems',
                'slug' => 'skynet-systems',
                'logo' => 'images/companies/skynet.svg',
                'website' => 'https://www.skynet.com',
                'location' => 'Newark, NJ',
                'industry' => 'Cloud Infrastructure',
                'description' => 'Skynet Systems delivers resilient cloud infrastructure and observability tooling.',
                'listing' => [
                    'title' => 'DevOps Engineer',
                    'tags' => 'Backend, API, MySQL',
                ],
            ],
            [
                'name' => 'Wonka Industries',
                'slug' => 'wonka-industries',
                'logo' => 'images/companies/wonka.svg',
                'website' => 'https://www.wonka.com',
                'location' => 'Boston, MA',
                'industry' => 'Consumer Tech',
                'description' => 'Wonka Industries creates playful consumer products powered by thoughtful engineering.',
                'listing' => [
                    'title' => 'Frontend Engineer',
                    'tags' => 'Frontend, Vue, API',
                ],
            ],
            [
                'name' => 'North IT Up',
                'slug' => 'north-it-up',
                'logo' => 'images/companies/north-it-up.svg',
                'website' => 'https://www.northitup.com',
                'location' => 'Remote',
                'industry' => 'IT Consulting & Careers',
                'description' => 'North IT Up helps people level up their tech careers with modern IT consulting and learning.',
                'listing' => [
                    'title' => 'Full stack Laravel Developer',
                    'tags' => 'Laravel, Vue, API',
                ],
            ],
        ];

        foreach ($companies as $data) {
            $listing = $data['listing'];
            unset($data['listing']);

            $company = Company::create($data);

            Listing::factory()->create([
                'user_id' => $user->id,
                'company_id' => $company->id,
                'company' => $company->name,
                'logo' => $company->logo,
                'website' => $company->website,
                'location' => $company->location,
                'title' => $listing['title'],
                'tags' => $listing['tags'],
            ]);
        }
    }
}
