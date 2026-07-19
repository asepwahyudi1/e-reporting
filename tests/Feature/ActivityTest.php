<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Activity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_users_are_redirected_to_login(): void
    {
        $response = $this->get('/activities');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_users_can_view_activities(): void
    {
        $user = User::create([
            'name' => 'Test Petugas',
            'email' => 'petugas@sppg.com',
            'password' => bcrypt('password'),
            'role' => 'petugas',
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)->get('/activities');

        $response->assertStatus(200);
    }

    public function test_petugas_can_create_activity(): void
    {
        $user = User::create([
            'name' => 'Test Petugas',
            'email' => 'petugas@sppg.com',
            'password' => bcrypt('password'),
            'role' => 'petugas',
            'status' => 'active',
        ]);

        $response = $this->actingAs($user)->post('/activities', [
            'title' => 'Kegiatan Test',
            'description' => 'Ini deskripsi test.',
            'location' => 'Lahan A',
            'activity_date' => '2026-07-18',
            'category' => 'Produksi',
            'status' => 'Draft',
        ]);

        $response->assertRedirect('/activities');
        $this->assertDatabaseHas('activities', [
            'title' => 'Kegiatan Test',
            'category' => 'Produksi',
            'created_by' => $user->id,
        ]);
    }

    public function test_petugas_cannot_delete_activity(): void
    {
        $petugas = User::create([
            'name' => 'Test Petugas',
            'email' => 'petugas@sppg.com',
            'password' => bcrypt('password'),
            'role' => 'petugas',
            'status' => 'active',
        ]);

        $admin = User::create([
            'name' => 'Test Admin',
            'email' => 'admin@sppg.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        $activity = Activity::create([
            'title' => 'Kegiatan Petugas',
            'description' => 'Desc',
            'location' => 'Lahan B',
            'activity_date' => '2026-07-18',
            'category' => 'Monitoring',
            'status' => 'Published',
            'created_by' => $petugas->id,
        ]);

        // Act as petugas and try to delete
        $response = $this->actingAs($petugas)->delete("/activities/{$activity->id}");
        $response->assertStatus(403);
        $this->assertDatabaseHas('activities', ['id' => $activity->id]);

        // Act as admin and try to delete
        $response = $this->actingAs($admin)->delete("/activities/{$activity->id}");
        $response->assertRedirect('/activities');
        $this->assertDatabaseMissing('activities', ['id' => $activity->id]);
    }
}
