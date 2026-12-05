<?php

namespace Tests\Feature;

use App\Models\GenerationJob;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'role'      => 'admin',
            'is_active' => true,
        ]);
    }

    public function test_admin_dashboard_and_routes_block_non_admin_and_render_for_admin(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $admin    = $this->createAdmin();

        $this->actingAs($customer)->get('/admin')->assertStatus(403);
        $this->actingAs($customer)->get('/admin/pelanggan')->assertStatus(403);
        $this->actingAs($customer)->get('/admin/paket')->assertStatus(403);
        $this->actingAs($customer)->get('/admin/template-publik')->assertStatus(403);
        $this->actingAs($customer)->get('/admin/statistik')->assertStatus(403);

        $this->actingAs($admin)->get('/admin')
            ->assertOk()
            ->assertSee('Admin Dashboard')
            ->assertSee(route('admin.pelanggan'))
            ->assertSee(route('admin.template-publik'))
            ->assertSee(route('admin.paket'))
            ->assertSee(route('admin.statistik'));
    }

    public function test_admin_can_toggle_customer_and_kill_active_sessions_while_preserving_data(): void
    {
        $admin    = $this->createAdmin();
        $customer = User::factory()->create(['role' => 'customer', 'is_active' => true]);

        $template = Template::create([
            'user_id'         => $customer->id,
            'name'            => 'Template Pelanggan',
            'background_path' => 'users/1/templates/bg.png',
            'text_elements'   => [['type' => 'name', 'x_pct' => 50, 'y_pct' => 50, 'font' => 'Italianno-Regular', 'size' => 100, 'color' => '#000000', 'align' => 'center']],
            'is_public'       => false,
        ]);

        DB::table('sessions')->insert([
            'id'            => 'sess-active-1',
            'user_id'       => $customer->id,
            'ip_address'    => '127.0.0.1',
            'user_agent'    => 'Test',
            'payload'       => 'test',
            'last_activity' => time(),
        ]);

        $this->actingAs($admin)
            ->post(route('admin.pelanggan.toggle', $customer))
            ->assertRedirect();

        $customer->refresh();
        $this->assertFalse($customer->is_active);
        $this->assertSame(0, DB::table('sessions')->where('user_id', $customer->id)->count());
        $this->assertDatabaseHas('templates', ['id' => $template->id]);

        $this->actingAs($admin)
            ->post(route('admin.pelanggan.toggle', $customer))
            ->assertRedirect();

        $this->assertTrue($customer->fresh()->is_active);
    }

    public function test_admin_can_activate_and_extend_customer_subscription_manually(): void
    {
        $admin    = $this->createAdmin();
        $customer = User::factory()->create(['role' => 'customer', 'is_active' => true]);
        $plan     = SubscriptionPlan::create([
            'name'            => 'Pro',
            'price'           => 100000,
            'duration_days'   => 30,
            'quota_per_month' => 500,
            'is_active'       => true,
            'sort_order'      => 1,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.pelanggan.subscription', $customer), [
                'subscription_plan_id' => $plan->id,
            ])
            ->assertRedirect();

        $sub = $customer->activeSubscription()->first();
        $this->assertNotNull($sub);
        $expectedEnd = now()->startOfDay()->addDays(30)->toDateString();
        $this->assertSame($expectedEnd, $sub->ends_at->toDateString());

        // Perpanjang lagi 30 hari dari tanggal berakhir saat ini
        $this->actingAs($admin)
            ->post(route('admin.pelanggan.subscription', $customer), [
                'subscription_plan_id' => $plan->id,
            ])
            ->assertRedirect();

        $this->assertSame(
            now()->startOfDay()->addDays(60)->toDateString(),
            $sub->fresh()->ends_at->toDateString()
        );
    }

    public function test_admin_subscription_plan_crud_and_validation(): void
    {
        $admin = $this->createAdmin();

        // Harga 0 ditolak (Requirement 7.6: harga > 0)
        $this->actingAs($admin)
            ->from(route('admin.paket'))
            ->post(route('admin.paket.store'), [
                'name'            => 'Gratis Salah',
                'price'           => 0,
                'duration_days'   => 30,
                'quota_per_month' => 10,
            ])
            ->assertSessionHasErrors(['price']);

        // Tambah paket valid tanpa sort_order
        $this->actingAs($admin)
            ->post(route('admin.paket.store'), [
                'name'            => 'Starter',
                'description'     => 'Paket pemula',
                'price'           => 50000,
                'duration_days'   => 30,
                'quota_per_month' => 100,
            ])
            ->assertRedirect();

        $plan = SubscriptionPlan::where('name', 'Starter')->firstOrFail();
        $this->assertTrue($plan->is_active);
        $this->assertSame(0, (int) $plan->sort_order);

        // Update dengan checkbox is_active tidak dicentang -> jadi nonaktif
        $this->actingAs($admin)
            ->put(route('admin.paket.update', $plan), [
                'name'            => 'Starter Updated',
                'price'           => 75000,
                'duration_days'   => 60,
                'quota_per_month' => 200,
            ])
            ->assertRedirect();

        $plan->refresh();
        $this->assertSame('Starter Updated', $plan->name);
        $this->assertFalse($plan->is_active);

        $this->actingAs($admin)
            ->delete(route('admin.paket.destroy', $plan))
            ->assertRedirect();

        $this->assertDatabaseMissing('subscription_plans', ['id' => $plan->id]);
    }

    public function test_admin_public_template_upload_preview_edit_and_delete_preserves_customer_clones(): void
    {
        Storage::fake('local');
        $admin    = $this->createAdmin();
        $customer = User::factory()->create(['role' => 'customer']);

        // Tolak file bukan gambar asli meskipun berekstensi png
        $fakePng = UploadedFile::fake()->create('palsu.png', 10, 'image/png');
        $this->actingAs($admin)
            ->from(route('admin.template-publik'))
            ->post(route('admin.template-publik.store'), [
                'name'       => 'Template Palsu',
                'background' => $fakePng,
            ])
            ->assertSessionHasErrors(['background']);

        // Upload gambar PNG asli
        $validPng = UploadedFile::fake()->image('sertifikat.png', 800, 600);
        $this->actingAs($admin)
            ->post(route('admin.template-publik.store'), [
                'name'       => 'Template Resmi',
                'background' => $validPng,
            ])
            ->assertRedirect();

        $publicTpl = Template::where('is_public', true)->firstOrFail();
        Storage::disk('local')->assertExists($publicTpl->background_path);

        // Preview background & halaman edit
        $this->actingAs($admin)->get(route('admin.template-publik.preview', $publicTpl))->assertOk();
        $this->actingAs($admin)->get(route('admin.template-publik.edit', $publicTpl))->assertOk()->assertSee('Template Resmi');

        // Buat salinan customer
        $clone = Template::create([
            'user_id'         => $customer->id,
            'name'            => 'Salinan Customer',
            'background_path' => $publicTpl->background_path,
            'text_elements'   => $publicTpl->text_elements,
            'is_public'       => false,
            'cloned_from'     => $publicTpl->id,
        ]);

        // Update template publik dengan posisi valid
        $this->actingAs($admin)
            ->put(route('admin.template-publik.update', $publicTpl), [
                'name'          => 'Template Resmi v2',
                'text_elements' => json_encode([[
                    'type'  => 'name',
                    'x_pct' => 55,
                    'y_pct' => 50,
                    'font'  => 'GreatVibes-Regular',
                    'size'  => 120,
                    'color' => '#112233',
                    'align' => 'center',
                ]]),
            ])
            ->assertRedirect();

        $this->assertSame('Template Resmi v2', $publicTpl->fresh()->name);
        $this->assertSame('Salinan Customer', $clone->fresh()->name);

        // Hapus template publik -> salinan & file background tetap dipertahankan
        $bgPath = $publicTpl->background_path;
        $this->actingAs($admin)
            ->delete(route('admin.template-publik.destroy', $publicTpl))
            ->assertRedirect();

        $this->assertDatabaseMissing('templates', ['id' => $publicTpl->id]);
        $this->assertDatabaseHas('templates', ['id' => $clone->id]);
        Storage::disk('local')->assertExists($bgPath);
    }

    public function test_admin_statistics_displays_metrics_and_validates_date_range(): void
    {
        $admin    = $this->createAdmin();
        $customer = User::factory()->create(['role' => 'customer', 'is_active' => true]);

        $plan = SubscriptionPlan::create([
            'name'            => 'Basic',
            'price'           => 50000,
            'duration_days'   => 30,
            'quota_per_month' => 100,
            'is_active'       => true,
        ]);

        Subscription::create([
            'user_id'              => $customer->id,
            'subscription_plan_id' => $plan->id,
            'starts_at'            => now()->toDateString(),
            'ends_at'              => now()->addDays(15)->toDateString(),
            'status'               => 'active',
        ]);

        $job1 = GenerationJob::create([
            'user_id'       => $customer->id,
            'template_name' => 'Seminar A',
            'type'          => 'bulk',
            'status'        => 'done',
            'total_count'   => 12,
            'success_count' => 12,
            'failed_count'  => 0,
        ]);
        $job1->created_at = now()->subDays(2);
        $job1->save();

        $job2 = GenerationJob::create([
            'user_id'       => $customer->id,
            'template_name' => 'Seminar Lama',
            'type'          => 'single',
            'status'        => 'done',
            'total_count'   => 1,
            'success_count' => 1,
            'failed_count'  => 0,
        ]);
        $job2->created_at = now()->subMonths(2);
        $job2->save();

        // Filter tanggal valid (7 hari terakhir)
        $start = now()->subDays(7)->toDateString();
        $end   = now()->toDateString();

        $this->actingAs($admin)
            ->get(route('admin.statistik', ['start_date' => $start, 'end_date' => $end]))
            ->assertOk()
            ->assertSee('Seminar A')
            ->assertDontSee('Seminar Lama');

        // Rentang tidak valid (start_date > end_date)
        $this->actingAs($admin)
            ->get(route('admin.statistik', ['start_date' => $end, 'end_date' => $start]))
            ->assertOk()
            ->assertSee('Tanggal mulai tidak boleh lebih besar dari tanggal akhir.')
            ->assertDontSee('Jumlah Generation Job pada Rentang Ini');
    }
}
