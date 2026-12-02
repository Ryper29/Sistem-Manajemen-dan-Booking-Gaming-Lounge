<?php

namespace Tests\Feature;

use App\Models\Hub;
use App\Models\Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WarnetVipTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): User
    {
        return User::factory()->create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'role' => 'admin',
        ]);
    }

    private function makeCustomer(string $email = 'customer@test.com'): User
    {
        return User::factory()->create([
            'name' => 'Customer Test',
            'email' => $email,
            'role' => 'customer',
        ]);
    }

    private function makeHub(array $overrides = []): Hub
    {
        return Hub::create(array_merge([
            'hub_number' => 'HUB-01',
            'tier' => 'Standard',
            'facilities' => 'PS5, DualSense',
            'price_per_hour' => 15000,
            'status' => 'Tersedia',
        ], $overrides));
    }

    public function test_welcome_page_and_guest_redirect_work_without_loop(): void
    {
        $welcome = $this->get('/');
        $welcome->assertStatus(200)
            ->assertSee('GTA V')
            ->assertSee('GTA VI')
            ->assertSee('EA FC 26')
            ->assertSee('TEKKEN 8')
            ->assertSee('MINECRAFT')
            ->assertSee('PILIHAN FAVORIT')
            ->assertDontSee('ROBLOX')
            ->assertDontSee('Rekomendasi');

        $this->get('/login')
            ->assertStatus(200)
            ->assertSee('tabindex="-1"', false);
        $this->get('/register')
            ->assertStatus(200)
            ->assertSee('tabindex="-1"', false);

        $admin = $this->makeAdmin();
        $this->actingAs($admin)->get('/login')->assertRedirect(route('hubs.index'));

        $customer = $this->makeCustomer();
        $this->actingAs($customer)->get('/login')->assertRedirect(route('customer.dashboard'));
        $this->actingAs($customer)->get('/register')->assertRedirect(route('customer.dashboard'));
    }

    public function test_customer_can_register_login_and_logout(): void
    {
        $registerResponse = $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $registerResponse->assertRedirect(route('customer.dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'budi@example.com',
            'role' => 'customer',
        ]);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        // Login menggunakan email
        $this->post('/login', [
            'login' => 'budi@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('customer.dashboard'));

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        // Customer dapat login menggunakan nama (case-insensitive)
        $this->post('/login', [
            'login' => 'budi santoso',
            'password' => 'password123',
        ])->assertRedirect(route('customer.dashboard'));

        $this->post('/logout')->assertRedirect('/login');

        // Admin hanya dapat login menggunakan email, ditolak jika menggunakan nama
        $this->makeAdmin();
        $this->post('/login', [
            'login' => 'Admin Test',
            'password' => 'password',
        ])->assertSessionHasErrors('login');
    }

    public function test_role_middleware_blocks_cross_role_access(): void
    {
        $admin = $this->makeAdmin();
        $customer = $this->makeCustomer();

        $this->actingAs($customer)->get(route('hubs.index'))->assertStatus(403);
        $this->actingAs($admin)->get(route('customer.dashboard'))->assertStatus(403);
    }

    public function test_admin_can_create_hub_and_duplicate_or_invalid_status_is_rejected(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->post(route('hubs.store'), [
                'hub_number' => 'VIP-01',
                'tier' => 'VIP',
            ])
            ->assertRedirect(route('hubs.index'));

        $this->assertDatabaseHas('hubs', [
            'hub_number' => 'VIP-01',
            'tier' => 'VIP',
            'price_per_hour' => 25000,
            'status' => 'Tersedia',
        ]);

        $this->actingAs($admin)
            ->post(route('hubs.store'), [
                'hub_number' => 'VIP-01',
                'tier' => 'VIP',
            ])
            ->assertSessionHasErrors('hub_number');

        $hub = Hub::where('hub_number', 'VIP-01')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('hubs.update', $hub->id), ['status' => 'StatusNgawur'])
            ->assertSessionHasErrors('status');
    }

    public function test_admin_stopping_hub_completes_active_transaction(): void
    {
        $admin = $this->makeAdmin();
        $hub = $this->makeHub(['status' => 'Disewa']);

        $tx = Transaction::create([
            'hub_id' => $hub->id,
            'customer_name' => 'Andi',
            'duration_hours' => 2,
            'add_on_name' => null,
            'add_on_price' => 0,
            'total_price' => 30000,
            'start_time' => now()->subHour(),
            'end_time' => now()->addHour(),
            'status' => 'Active',
        ]);

        $this->actingAs($admin)
            ->put(route('hubs.update', $hub->id), ['status' => 'Tersedia'])
            ->assertRedirect(route('hubs.index'));

        $this->assertDatabaseHas('hubs', [
            'id' => $hub->id,
            'status' => 'Tersedia',
        ]);
        $this->assertDatabaseHas('transactions', [
            'id' => $tx->id,
            'status' => 'Completed',
        ]);
    }

    public function test_back_to_back_bookings_allowed_while_overlapping_rejected(): void
    {
        $admin = $this->makeAdmin();
        $hub = $this->makeHub();

        $firstStart = now()->addHours(2)->startOfHour();
        $firstEnd = (clone $firstStart)->addHours(2);

        $this->actingAs($admin)
            ->post(route('transactions.store'), [
                'hub_id' => $hub->id,
                'customer_name' => 'Pemain Satu',
                'start_time' => $firstStart->format('Y-m-d\TH:i'),
                'duration_hours' => 2,
                'add_on' => 'snack',
            ])
            ->assertRedirect(route('hubs.index'));

        // Back-to-back tepat di jam selesai pertama harus diperbolehkan
        $this->actingAs($admin)
            ->post(route('transactions.store'), [
                'hub_id' => $hub->id,
                'customer_name' => 'Pemain Dua',
                'start_time' => $firstEnd->format('Y-m-d\TH:i'),
                'duration_hours' => 1,
            ])
            ->assertRedirect(route('hubs.index'));

        // Jadwal bentrok harus ditolak
        $this->actingAs($admin)
            ->post(route('transactions.store'), [
                'hub_id' => $hub->id,
                'customer_name' => 'Pemain Bentrok',
                'start_time' => (clone $firstStart)->addHour()->format('Y-m-d\TH:i'),
                'duration_hours' => 2,
            ])
            ->assertSessionHasErrors('msg');
    }

    public function test_admin_cannot_book_maintenance_hub_or_start_booking_on_busy_hub(): void
    {
        $admin = $this->makeAdmin();
        $maintenanceHub = $this->makeHub(['hub_number' => 'MNT-01', 'status' => 'Maintenance']);

        $this->actingAs($admin)
            ->post(route('transactions.store'), [
                'hub_id' => $maintenanceHub->id,
                'customer_name' => 'Budi',
                'start_time' => now()->addHour()->format('Y-m-d\TH:i'),
                'duration_hours' => 1,
            ])
            ->assertSessionHasErrors('msg');

        $busyHub = $this->makeHub(['hub_number' => 'HUB-02', 'status' => 'Disewa']);
        $bookedTx = Transaction::create([
            'hub_id' => $busyHub->id,
            'customer_name' => 'Citra',
            'duration_hours' => 1,
            'add_on_price' => 0,
            'total_price' => 15000,
            'start_time' => now()->addHours(3),
            'end_time' => now()->addHours(4),
            'status' => 'Booked',
        ]);

        $this->actingAs($admin)
            ->put(route('transactions.start', $bookedTx->id))
            ->assertSessionHasErrors('msg');

        $this->assertDatabaseHas('transactions', [
            'id' => $bookedTx->id,
            'status' => 'Booked',
        ]);
    }

    public function test_customer_dashboard_booking_and_validation_rules(): void
    {
        $customer = $this->makeCustomer();
        $hub = $this->makeHub(['hub_number' => 'HUB-01']);
        $maintenanceHub = $this->makeHub(['hub_number' => 'HUB-99', 'status' => 'Maintenance']);

        $dashboard = $this->actingAs($customer)->get(route('customer.dashboard'));
        $dashboard->assertStatus(200);
        $dashboard->assertSee('HUB-01');
        $dashboard->assertDontSee('HUB_HUB-01');

        // Menit berjalan dari datetime-local harus diterima
        $currentMinute = Carbon::now()->format('Y-m-d\TH:i');
        $this->actingAs($customer)
            ->post(route('customer.store'), [
                'hub_id' => $hub->id,
                'start_time' => $currentMinute,
                'duration_hours' => 2,
                'add_on' => 'vr_gear',
            ])
            ->assertRedirect(route('customer.dashboard'));

        $this->assertDatabaseHas('transactions', [
            'user_id' => $customer->id,
            'hub_id' => $hub->id,
            'total_price' => (2 * 15000) + 25000,
            'status' => 'Active',
        ]);

        // Ruangan maintenance tidak bisa dibuka form booking maupun disubmit
        $this->actingAs($customer)
            ->get(route('customer.booking', $maintenanceHub->id))
            ->assertRedirect(route('customer.dashboard'));

        $this->actingAs($customer)
            ->post(route('customer.store'), [
                'hub_id' => $maintenanceHub->id,
                'start_time' => now()->addHour()->format('Y-m-d\TH:i'),
                'duration_hours' => 1,
            ])
            ->assertSessionHasErrors('msg');

        // Add-on invalid ditolak
        $this->actingAs($customer)
            ->post(route('customer.store'), [
                'hub_id' => $hub->id,
                'start_time' => now()->addHours(4)->format('Y-m-d\TH:i'),
                'duration_hours' => 1,
                'add_on' => 'invalid_addon',
            ])
            ->assertSessionHasErrors('add_on');

        // Ruangan yang sedang Disewa menampilkan jam kosong dan menyarankan start_time di form booking
        $activeTx = Transaction::where('hub_id', $hub->id)->where('status', 'Active')->firstOrFail();
        $expectedTime = $activeTx->end_time->format('H:i');
        $expectedInputValue = $activeTx->end_time->format('Y-m-d\TH:i');

        $this->actingAs($customer)
            ->get(route('customer.dashboard'))
            ->assertStatus(200)
            ->assertSee('Kosong pukul ' . $expectedTime)
            ->assertSee('Jadwalkan nanti');

        $this->actingAs($customer)
            ->get(route('customer.booking', $hub->id))
            ->assertStatus(200)
            ->assertSee($expectedInputValue);
    }

    public function test_admin_booking_list_and_reports_pages_render_empty_and_populated(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)->get(route('transactions.booking'))->assertStatus(200);
        $this->actingAs($admin)->get(route('reports.index'))->assertStatus(200);

        $hub = $this->makeHub(['hub_number' => 'VIP-02', 'tier' => 'VIP', 'price_per_hour' => 25000]);

        Transaction::create([
            'hub_id' => $hub->id,
            'customer_name' => 'Dina',
            'duration_hours' => 2,
            'add_on_price' => 0,
            'total_price' => 50000,
            'start_time' => now()->addHours(2),
            'end_time' => now()->addHours(4),
            'status' => 'Booked',
        ]);

        Transaction::create([
            'hub_id' => $hub->id,
            'customer_name' => 'Eko',
            'duration_hours' => 3,
            'add_on_price' => 0,
            'total_price' => 75000,
            'start_time' => now()->subHours(4),
            'end_time' => now()->subHour(),
            'status' => 'Completed',
        ]);

        $this->actingAs($admin)
            ->get(route('transactions.booking'))
            ->assertStatus(200)
            ->assertSee('Dina')
            ->assertSee('VIP-02');

        $this->actingAs($admin)
            ->get(route('reports.index'))
            ->assertStatus(200)
            ->assertSee('Eko')
            ->assertSee('75.000');
    }
}
