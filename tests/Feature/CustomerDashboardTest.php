<?php

namespace Tests\Feature;

use App\Models\GenerationJob;
use App\Models\Subscription;
use App\Models\SubscriptionOrder;
use App\Models\SubscriptionPlan;
use App\Models\Template;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CustomerDashboardTest extends TestCase
{
    use RefreshDatabase;

    private array $tempDirs = [];

    protected function tearDown(): void
    {
        foreach ($this->tempDirs as $dir) {
            if (is_dir($dir)) {
                File::deleteDirectory($dir);
            }
        }
        parent::tearDown();
    }

    public function test_customer_dashboard_and_pages_render_with_active_links(): void
    {
        $customer = User::factory()->create(['role' => 'customer', 'is_active' => true]);
        SubscriptionPlan::create([
            'name'            => 'Pro',
            'price'           => 99000,
            'duration_days'   => 30,
            'quota_per_month' => 250,
            'is_active'       => true,
        ]);

        $this->actingAs($customer)->get('/dashboard')
            ->assertOk()
            ->assertSee(route('customer.langganan'))
            ->assertSee(route('customer.templates'))
            ->assertSee(route('customer.riwayat'))
            ->assertSee(route('customer.sertifikat'))
            ->assertSee(route('customer.bulk'))
            ->assertSee('Pro');

        $this->actingAs($customer)->get(route('customer.langganan'))
            ->assertOk()
            ->assertSee('Pro')
            ->assertSee('assets/image.png')
            ->assertSee('TOKO ADIT, Konter')
            ->assertSee('ID1026656061003')
            ->assertSee('901504350670')
            ->assertSee('083829566128')
            ->assertSee('Aditya Novirman');
        $this->actingAs($customer)->get(route('customer.templates'))->assertOk();
        $this->actingAs($customer)->get(route('customer.riwayat'))->assertOk();
        $this->actingAs($customer)->get(route('customer.sertifikat'))->assertOk();
        $this->actingAs($customer)->get(route('customer.bulk'))->assertOk();
    }

    public function test_customer_order_and_admin_approval_sync_subscription_lifecycle(): void
    {
        Storage::fake('local');

        $admin    = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $customer = User::factory()->create(['role' => 'customer', 'is_active' => true]);
        $plan     = SubscriptionPlan::create([
            'name'            => 'Bulanan',
            'price'           => 100000,
            'duration_days'   => 30,
            'quota_per_month' => 200,
            'is_active'       => true,
        ]);

        // 1. Customer kirim pesanan QRIS beserta bukti transfer
        $proof = UploadedFile::fake()->image('bukti.jpg', 400, 300);
        $this->actingAs($customer)
            ->post(route('customer.langganan.order'), [
                'subscription_plan_id' => $plan->id,
                'payment_method'       => 'qris',
                'payment_note'         => 'Bayar QRIS TOKO ADIT a.n. Pelanggan',
                'payment_proof'        => $proof,
            ])
            ->assertRedirect(route('customer.langganan'));

        $order = SubscriptionOrder::where('user_id', $customer->id)->firstOrFail();
        $this->assertSame('pending', $order->status);
        $this->assertNull($customer->activeSubscription()->first());
        Storage::disk('local')->assertExists($order->payment_proof_path);

        // Customer lain tidak boleh akses bukti/batal pesanan orang lain
        $other = User::factory()->create(['role' => 'customer']);
        $this->actingAs($other)->get(route('customer.langganan.proof', $order))->assertStatus(403);
        $this->actingAs($other)->post(route('customer.langganan.cancel', $order))->assertStatus(403);

        // 2. Admin setujui pesanan -> langganan aktif mulai hari ini
        $this->actingAs($admin)
            ->post(route('admin.pembayaran.approve', $order))
            ->assertRedirect();

        $this->assertSame('approved', $order->fresh()->status);
        $sub = $customer->activeSubscription()->first();
        $this->assertNotNull($sub);
        $this->assertSame(now()->startOfDay()->addDays(30)->toDateString(), $sub->ends_at->toDateString());

        // 3. Customer kirim pesanan perpanjangan lalu dibatalkan -> langganan sebelumnya tetap utuh
        $this->actingAs($customer)
            ->post(route('customer.langganan.order'), [
                'subscription_plan_id' => $plan->id,
                'payment_method'       => 'seabank',
            ])
            ->assertRedirect();

        $order2 = SubscriptionOrder::where('user_id', $customer->id)->latest('id')->firstOrFail();
        $this->actingAs($customer)
            ->post(route('customer.langganan.cancel', $order2))
            ->assertRedirect();

        $this->assertSame('cancelled', $order2->fresh()->status);
        $this->assertSame(now()->startOfDay()->addDays(30)->toDateString(), $sub->fresh()->ends_at->toDateString());

        // 4. Customer kirim pesanan perpanjangan lalu ditolak Admin -> langganan tetap utuh
        $this->actingAs($customer)
            ->post(route('customer.langganan.order'), [
                'subscription_plan_id' => $plan->id,
                'payment_method'       => 'dana',
            ])
            ->assertRedirect();

        $order3 = SubscriptionOrder::where('user_id', $customer->id)->latest('id')->firstOrFail();
        $this->actingAs($admin)
            ->post(route('admin.pembayaran.reject', $order3), ['admin_note' => 'Nominal tidak sesuai'])
            ->assertRedirect();

        $this->assertSame('rejected', $order3->fresh()->status);
        $this->assertSame(now()->startOfDay()->addDays(30)->toDateString(), $sub->fresh()->ends_at->toDateString());

        // 5. Customer kirim pesanan perpanjangan lalu disetujui Admin -> ends_at bertambah 30 hari dari ends_at sekarang
        $this->actingAs($customer)
            ->post(route('customer.langganan.order'), [
                'subscription_plan_id' => $plan->id,
                'payment_method'       => 'qris',
            ])
            ->assertRedirect();

        $order4 = SubscriptionOrder::where('user_id', $customer->id)->latest('id')->firstOrFail();
        $this->actingAs($admin)
            ->post(route('admin.pembayaran.approve', $order4))
            ->assertRedirect();

        $this->assertSame(
            now()->startOfDay()->addDays(60)->toDateString(),
            $sub->fresh()->ends_at->toDateString()
        );
    }

    public function test_customer_template_validation_and_clone_delete_safety(): void
    {
        Storage::fake('local');

        $customer = User::factory()->create(['role' => 'customer', 'is_active' => true]);
        $publicBg = UploadedFile::fake()->image('public-bg.png', 800, 600)->store('public-templates', 'local');

        $publicTpl = Template::create([
            'user_id'         => null,
            'name'            => 'Publik Standar',
            'background_path' => $publicBg,
            'text_elements'   => [['type' => 'name', 'x_pct' => 50, 'y_pct' => 50, 'font' => 'Italianno-Regular', 'size' => 120, 'color' => '#0d1b3e', 'align' => 'center']],
            'is_public'       => true,
        ]);

        // Tanpa langganan aktif: ditolak membuat atau menyalin template
        $this->actingAs($customer)
            ->post(route('customer.template.store'), [
                'name'       => 'Template Baru',
                'background' => UploadedFile::fake()->image('bg.png', 800, 600),
            ])
            ->assertRedirect(route('customer.templates'))
            ->assertSessionHasErrors(['sub']);

        $this->actingAs($customer)
            ->post(route('customer.template.clone', $publicTpl))
            ->assertRedirect(route('customer.templates'))
            ->assertSessionHasErrors(['sub']);

        // Aktifkan langganan
        $plan = SubscriptionPlan::create([
            'name'            => 'Pro',
            'price'           => 100000,
            'duration_days'   => 30,
            'quota_per_month' => 100,
            'is_active'       => true,
        ]);
        Subscription::create([
            'user_id'              => $customer->id,
            'subscription_plan_id' => $plan->id,
            'starts_at'            => now()->toDateString(),
            'ends_at'              => now()->addDays(30)->toDateString(),
            'status'               => 'active',
        ]);

        // Salin template publik -> edit dengan elemen tidak valid ditolak -> hapus salinan tidak menghapus background publik
        $this->actingAs($customer)->post(route('customer.template.clone', $publicTpl))->assertRedirect();
        $clone = Template::where('user_id', $customer->id)->firstOrFail();

        $this->actingAs($customer)
            ->from(route('customer.template.edit', $clone))
            ->put(route('customer.template.update', $clone), [
                'name'          => 'Salinan Edit',
                'text_elements' => json_encode([[
                    'type'  => 'name',
                    'x_pct' => 150,
                    'y_pct' => 50,
                    'font'  => 'Italianno-Regular',
                    'size'  => 100,
                    'color' => '#0d1b3e',
                    'align' => 'center',
                ]]),
            ])
            ->assertSessionHasErrors(['text_elements']);

        $this->actingAs($customer)->delete(route('customer.template.destroy', $clone))->assertRedirect();
        Storage::disk('local')->assertExists($publicBg);
    }

    public function test_customer_single_and_bulk_generation_and_riwayat_download(): void
    {
        $customer = User::factory()->create(['role' => 'customer', 'is_active' => true]);
        $other    = User::factory()->create(['role' => 'customer', 'is_active' => true]);
        $this->tempDirs[] = storage_path('app/users/' . $customer->id);

        $plan = SubscriptionPlan::create([
            'name'            => 'Starter',
            'price'           => 50000,
            'duration_days'   => 30,
            'quota_per_month' => 3,
            'is_active'       => true,
        ]);

        $sub = Subscription::create([
            'user_id'              => $customer->id,
            'subscription_plan_id' => $plan->id,
            'starts_at'            => now()->toDateString(),
            'ends_at'              => now()->addDays(30)->toDateString(),
            'status'               => 'active',
        ]);

        $tpl = Template::create([
            'user_id'         => null,
            'name'            => 'Template Default',
            'background_path' => 'missing-uses-fallback.png',
            'text_elements'   => [['type' => 'name', 'x_pct' => 50, 'y_pct' => 45.5, 'font' => 'Italianno-Regular', 'size' => 120, 'color' => '#0d1b3e', 'align' => 'center']],
            'is_public'       => true,
        ]);

        // Single generate -> berhasil, kuota berkurang 1, tersimpan untuk download ulang di Riwayat
        $this->actingAs($customer)
            ->get(route('customer.sertifikat.download', ['nama' => 'Budi Santoso', 'template_id' => $tpl->id]))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');

        $this->assertSame(1, $sub->fresh()->quota_used_this_month);
        $singleJob = GenerationJob::where('user_id', $customer->id)->where('type', 'single')->firstOrFail();

        // Bulk CSV dengan 1 baris kosong + 3 nama (sisa kuota tinggal 2 -> 2 diproses, 1 ditolak)
        $csvContent = "nama\nSiti\n\nAhmad\nDewi\n";
        $csvFile = UploadedFile::fake()->createWithContent('peserta.csv', $csvContent);

        $this->actingAs($customer)
            ->post(route('customer.bulk.generate'), [
                'csv_file'    => $csvFile,
                'template_id' => $tpl->id,
                'kolom_nama'  => 'nama',
            ])
            ->assertRedirect(route('customer.riwayat'))
            ->assertSessionHas('success');

        $this->assertSame(3, $sub->fresh()->quota_used_this_month);
        $bulkJob = GenerationJob::where('user_id', $customer->id)->where('type', 'bulk')->firstOrFail();
        $this->assertSame(2, $bulkJob->success_count);

        // Customer nonaktifkan langganan -> tetap bisa melihat & mengunduh ulang riwayat (Req 6.5)
        $sub->update(['status' => 'expired']);

        $this->actingAs($customer)->get(route('customer.riwayat'))->assertOk()->assertSee('Download PNG')->assertSee('Download ZIP');
        $this->actingAs($customer)->get(route('customer.riwayat.download', $singleJob))->assertOk();
        $this->actingAs($customer)->get(route('customer.riwayat.download', $bulkJob))->assertOk();

        // Customer lain ditolak 403
        $this->actingAs($other)->get(route('customer.riwayat.download', $singleJob))->assertStatus(403);
        $this->actingAs($other)->get(route('customer.riwayat.download', $bulkJob))->assertStatus(403);
    }
}
