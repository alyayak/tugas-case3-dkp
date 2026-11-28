<?php

namespace Tests\Feature;

use App\Jobs\PurgeOldTrashedItemsJob;
use App\Jobs\RecordInventoryAuditJob;
use App\Livewire\Dashboard;
use App\Livewire\ItemsIndex;
use App\Models\AuditLog;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;
use Tests\TestCase;

class InventoryAppTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/items')->assertRedirect(route('login'));
        $this->get(route('register'))->assertStatus(200);
    }

    public function test_authenticated_pages_render_without_errors(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertStatus(200);

        $this->actingAs($user)
            ->get(route('items.index'))
            ->assertStatus(200);
    }

    public function test_user_can_register_with_hashed_password_and_login_logout(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $user = User::query()->where('email', 'budi@example.com')->firstOrFail();
        $this->assertNotSame('rahasia123', $user->password);
        $this->assertTrue(Hash::check('rahasia123', $user->password));

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();

        $this->post(route('login.store'), [
            'email' => 'budi@example.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post(route('login.store'), [
            'email' => 'budi@example.com',
            'password' => 'rahasia123',
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_livewire_crud_with_soft_delete_restore_and_force_delete(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        // Create
        Livewire::test(ItemsIndex::class)
            ->call('openCreateModal')
            ->set('code', 'INV-TST-001')
            ->set('name', 'Monitor Test 24 Inch')
            ->set('category', 'Elektronik')
            ->set('stock', 5)
            ->set('condition', 'Baik')
            ->set('location', 'Lab Uji')
            ->set('notes', 'Catatan awal')
            ->call('save')
            ->assertHasNoErrors();

        $item = Item::query()->where('code', 'INV-TST-001')->firstOrFail();
        $this->assertSame('Monitor Test 24 Inch', $item->name);

        // Update
        Livewire::test(ItemsIndex::class)
            ->call('openEditModal', $item->id)
            ->set('stock', 9)
            ->set('condition', 'Perlu Perbaikan')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('items', [
            'id' => $item->id,
            'stock' => 9,
            'condition' => 'Perlu Perbaikan',
        ]);

        // Soft Delete
        Livewire::test(ItemsIndex::class)
            ->call('softDelete', $item->id);

        $this->assertSoftDeleted('items', ['id' => $item->id]);

        // Restore
        Livewire::test(ItemsIndex::class)
            ->call('setViewMode', 'trashed')
            ->assertSee('Monitor Test 24 Inch')
            ->call('restore', $item->id);

        $this->assertNotSoftDeleted('items', ['id' => $item->id]);

        // Soft Delete again then Force Delete
        Livewire::test(ItemsIndex::class)
            ->call('softDelete', $item->id)
            ->call('setViewMode', 'trashed')
            ->call('confirmForceDelete', $item->id)
            ->call('forceDelete');

        $this->assertDatabaseMissing('items', ['id' => $item->id]);
    }

    public function test_dashboard_uses_cache_and_can_dispatch_audit_job(): void
    {
        $user = User::factory()->create(['name' => 'Admin Test']);
        $this->actingAs($user);

        Item::query()->create([
            'user_id' => $user->id,
            'code' => 'INV-CCH-001',
            'name' => 'Router Uji',
            'category' => 'Elektronik',
            'stock' => 3,
            'condition' => 'Baik',
            'location' => 'Lab 1',
        ]);

        Livewire::test(Dashboard::class)
            ->assertSee('Router Uji')
            ->assertSee(Item::DASHBOARD_CACHE_KEY);

        $this->assertTrue(Cache::has(Item::DASHBOARD_CACHE_KEY));

        Queue::fake();
        Livewire::test(Dashboard::class)
            ->call('dispatchAuditJob');

        Queue::assertPushed(RecordInventoryAuditJob::class);

        // Execute jobs synchronously to verify AuditLog creation & purge behavior
        (new RecordInventoryAuditJob($user->name))->handle();
        $this->assertSame(1, AuditLog::query()->count());

        (new PurgeOldTrashedItemsJob())->handle();
        $this->assertSame(2, AuditLog::query()->count());
    }
}
