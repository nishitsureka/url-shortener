<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Company;
use App\Models\ShortUrl;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class ShortUrlTest extends TestCase
{
    use DatabaseTransactions;

    /** @test */
    public function admin_can_create_short_url()
    {
        $admin = $this->createUser('admin');

        $this->actingAs($admin);

        $response = $this->post('/shorturls', [
            'original_url' => 'https://google.com'
        ]);

        $response->assertStatus(302);

        $this->assertDatabaseHas('short_urls', [
            'original_url' => 'https://google.com'
        ]);
    }

    /** @test */
    public function member_can_create_short_url()
    {
        $member = $this->createUser('member');

        $this->actingAs($member);

        $response = $this->post('/shorturls', [
            'original_url' => 'https://example.com'
        ]);

        $response->assertStatus(302);

        $this->assertDatabaseHas('short_urls', [
            'original_url' => 'https://example.com'
        ]);
    }

    /** @test */
    public function superadmin_cannot_create_short_url()
    {
        $superadmin = $this->createUser('superadmin');

        $this->actingAs($superadmin);

        $response = $this->post('/shorturls', [
            'original_url' => 'https://laravel.com'
        ]);

        $response->assertForbidden();
    }

    /** @test */
    public function short_url_is_publicly_resolvable()
    {
        $company = Company::factory()->create();
        $user = $this->createUser('admin', $company);

        ShortUrl::factory()->create([
            'short_code'   => 'TEST123',
            'original_url' => 'https://google.com',
            'company_id'   => $company->id,
            'user_id'      => $user->id,
        ]);

        $response = $this->get('/s/TEST123');

        $response->assertRedirect('https://google.com');
    }

    /** @test */
    public function admin_can_only_see_short_urls_from_their_company()
    {
        $company1 = Company::factory()->create();
        $company2 = Company::factory()->create();

        $admin = $this->createUser('admin', $company1);
        $otherUser = $this->createUser('member', $company2);

        ShortUrl::factory()->create([
            'company_id'   => $company1->id,
            'user_id'      => $admin->id,
            'original_url' => 'https://company1.com',
        ]);

        ShortUrl::factory()->create([
            'company_id'   => $company2->id,
            'user_id'      => $otherUser->id,
            'original_url' => 'https://company2.com',
        ]);

        $this->actingAs($admin);

        $response = $this->get('/shorturls');

        $response->assertStatus(200);
        $response->assertSee('https://company1.com');
        $response->assertDontSee('https://company2.com');
    }

    /** @test */
    public function member_can_only_see_short_urls_created_by_themselves()
    {
        $company = Company::factory()->create();

        $member1 = $this->createUser('member', $company);
        $member2 = $this->createUser('member', $company);

        ShortUrl::factory()->create([
            'company_id'   => $company->id,
            'user_id'      => $member1->id,
            'original_url' => 'https://member1.com',
        ]);

        ShortUrl::factory()->create([
            'company_id'   => $company->id,
            'user_id'      => $member2->id,
            'original_url' => 'https://member2.com',
        ]);

        $this->actingAs($member1);

        $response = $this->get('/shorturls');

        $response->assertStatus(200);
        $response->assertSee('https://member1.com');
        $response->assertDontSee('https://member2.com');
    }

    protected function createUser($role, $company = null)
    {
        if (!$company) {
            $company = Company::factory()->create();
        }

        return User::factory()->create([
            'role'       => $role,
            'company_id' => $company->id,
        ]);
    }
}