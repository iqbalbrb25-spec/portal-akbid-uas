<?php

namespace Tests\Feature;

use App\Models\CommunityService;
use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalAkbidTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_home_page_is_accessible(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Akademi Kebidanan');
    }

    public function test_public_community_service_index_and_detail_are_accessible(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $service = CommunityService::create([
            'user_id' => $user->id,
            'title' => 'Penyuluhan Gizi Ibu Hamil',
            'slug' => 'penyuluhan-gizi-ibu-hamil',
            'category' => 'Penyuluhan',
            'location' => 'Desa Sukamaju',
            'activity_date' => '2026-12-01',
            'lead_name' => 'Bd. Siti Rahmawati, M.Keb',
            'summary' => 'Ringkasan penyuluhan gizi.',
            'content' => 'Isi lengkap kegiatan penyuluhan gizi.',
        ]);

        $this->get(route('community-services.index'))
            ->assertStatus(200)
            ->assertSee($service->title);

        $this->get(route('community-services.show', $service))
            ->assertStatus(200)
            ->assertSee($service->title)
            ->assertSee($service->location);
    }

    public function test_guest_is_redirected_to_login_when_accessing_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_access_users_programs_and_facilities(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get(route('admin.users.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.programs.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.facilities.index'))->assertStatus(200);
    }

    public function test_editor_receives_403_for_users_programs_and_facilities(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);

        $this->actingAs($editor)->get(route('admin.users.index'))->assertStatus(403);
        $this->actingAs($editor)->get(route('admin.programs.index'))->assertStatus(403);
        $this->actingAs($editor)->get(route('admin.facilities.index'))->assertStatus(403);
    }

    public function test_editor_can_create_community_service(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);

        $response = $this->actingAs($editor)->post(route('admin.community-services.store'), [
            'title' => 'Bakti Sosial Kesehatan Ibu',
            'category' => 'Bakti Sosial',
            'location' => 'Kelurahan Sejahtera',
            'activity_date' => '2026-12-10',
            'lead_name' => 'Bd. Dewi Lestari',
            'summary' => 'Pemeriksaan gratis.',
            'content' => 'Detail kegiatan bakti sosial.',
        ]);

        $response->assertRedirect(route('admin.community-services.index'));
        $this->assertDatabaseHas('community_services', [
            'title' => 'Bakti Sosial Kesehatan Ibu',
            'slug' => 'bakti-sosial-kesehatan-ibu',
        ]);
    }

    public function test_admin_can_create_program_study(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.programs.store'), [
            'name' => 'D3 Kebidanan',
            'degree' => 'Diploma III (A.Md.Keb)',
            'description' => 'Program studi D3 Kebidanan.',
        ]);

        $response->assertRedirect(route('admin.programs.index'));
        $this->assertDatabaseHas('programs', [
            'name' => 'D3 Kebidanan',
            'slug' => 'd3-kebidanan',
        ]);
    }
}
