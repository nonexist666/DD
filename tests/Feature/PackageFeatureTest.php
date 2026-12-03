<?php

use App\Models\Invitation;
use App\Models\Template;
use App\Models\User;
use App\Services\PackageService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

function makePackageCustomer(): User
{
    return User::create([
        'name' => 'Customer',
        'email' => 'customer-'.Str::random(8).'@example.test',
        'password' => bcrypt('password'),
        'role' => 'customer',
        'kuota' => 5,
    ]);
}

function makePackageInvitation(string $paket = 'pro'): Invitation
{
    $template = Template::firstOrCreate(
        ['slug' => 'elegant-gold-classic'],
        ['nama_template' => 'Elegant Gold Classic', 'is_active' => true]
    );

    return Invitation::create([
        'user_id' => makePackageCustomer()->id,
        'template_id' => $template->id,
        'paket' => $paket,
        'slug' => 'test-'.Str::random(10),
        'nama_panggilan_pria' => 'Budi',
        'nama_lengkap_pria' => 'Budi Santoso',
        'nama_panggilan_wanita' => 'Siti',
        'nama_lengkap_wanita' => 'Siti Aminah',
        'tayang_mulai' => now(),
        'tayang_berakhir' => now()->addMonth(),
        'guest_token' => Str::random(32),
        'status' => 'active',
    ]);
}

function packageUpdatePayload(array $overrides = []): array
{
    return array_merge([
        'nama_panggilan_pria' => 'Budi',
        'nama_lengkap_pria' => 'Budi Santoso',
        'nama_panggilan_wanita' => 'Siti',
        'nama_lengkap_wanita' => 'Siti Aminah',
    ], $overrides);
}

it('membaca fitur dan batas paket dari konfigurasi', function () {
    $service = app(PackageService::class);

    expect($service->keys())->toBe(['hemat', 'pro', 'unlimited'])
        ->and($service->hasFeature('hemat', 'gallery'))->toBeFalse()
        ->and($service->hasFeature('pro', 'gallery'))->toBeTrue()
        ->and($service->limit('hemat', 'events'))->toBe(1)
        ->and($service->limit('pro', 'events'))->toBeNull()
        ->and($service->normalize('tidak-valid'))->toBe('pro');
});

it('menghapus kolom tier yang duplikat', function () {
    expect(Schema::hasColumn('invitations', 'tier'))->toBeFalse()
        ->and(Schema::hasColumn('invitations', 'paket'))->toBeTrue();
});

it('mengekspos fitur paket melalui model undangan', function () {
    $hemat = makePackageInvitation('hemat');
    $pro = makePackageInvitation('pro');

    expect($hemat->hasPackageFeature('love_story'))->toBeFalse()
        ->and($hemat->hasPackageFeature('gallery'))->toBeFalse()
        ->and($hemat->packageLabel())->toBe('Hemat')
        ->and($pro->hasPackageFeature('love_story'))->toBeTrue()
        ->and($pro->packageLimit('gallery_photos'))->toBe(10);
});

it('menampilkan pilihan paket di halaman buat undangan', function () {
    $user = makePackageCustomer();

    $response = $this->actingAs($user)->get(route('customer.invitations.create'));

    $response->assertOk()
        ->assertSee('Paket Hemat')
        ->assertSee('Paket Pro')
        ->assertSee('Paket Unlimited');
});

it('menampilkan ringkasan batas paket di halaman edit', function () {
    $invitation = makePackageInvitation('pro');

    $response = $this->actingAs($invitation->user)
        ->get(route('customer.invitations.edit', $invitation));

    $response->assertOk()
        ->assertSee('Paket Pro')
        ->assertSee('0 / 10');
});

it('membatasi jumlah acara sesuai paket hemat', function () {
    $invitation = makePackageInvitation('hemat');

    $response = $this->actingAs($invitation->user)->put(
        route('customer.invitations.update', $invitation),
        packageUpdatePayload([
            'events' => [
                ['nama_acara' => 'Akad', 'tanggal_waktu' => now()->addDay()->format('Y-m-d\TH:i'), 'lokasi_nama' => 'Masjid', 'lokasi_alamat' => 'Jl. A'],
                ['nama_acara' => 'Resepsi', 'tanggal_waktu' => now()->addDay()->format('Y-m-d\TH:i'), 'lokasi_nama' => 'Gedung', 'lokasi_alamat' => 'Jl. B'],
            ],
        ])
    );

    $response->assertRedirect(route('customer.invitations.edit', $invitation))
        ->assertSessionHas('warning');

    expect($invitation->events()->count())->toBe(1)
        ->and($invitation->events()->first()->nama_acara)->toBe('Akad');
});

it('mengabaikan fitur premium pada paket hemat', function () {
    Storage::fake('public');

    $invitation = makePackageInvitation('hemat');

    $response = $this->actingAs($invitation->user)->put(
        route('customer.invitations.update', $invitation),
        packageUpdatePayload([
            'love_stories' => [
                ['judul' => 'Pertama Bertemu', 'tahun' => 2020, 'deskripsi' => 'Di kampus.'],
            ],
            'digital_wallets' => [
                ['penyedia' => 'BCA', 'no_rekening' => '123456', 'nama_pemilik' => 'Budi'],
            ],
            'galeri_foto' => [UploadedFile::fake()->image('galeri.jpg')],
        ])
    );

    $response->assertRedirect(route('customer.invitations.edit', $invitation))
        ->assertSessionHas('warning');

    expect($invitation->loveStories()->count())->toBe(0)
        ->and($invitation->digitalWallets()->count())->toBe(0)
        ->and($invitation->galleries()->count())->toBe(0);
});

it('membatasi jumlah foto galeri sesuai kuota paket', function () {
    Storage::fake('public');

    $invitation = makePackageInvitation('pro');

    for ($i = 0; $i < 9; $i++) {
        $invitation->galleries()->create(['foto_url' => "galleries/{$i}.jpg"]);
    }

    $response = $this->actingAs($invitation->user)->put(
        route('customer.invitations.update', $invitation),
        packageUpdatePayload([
            'galeri_foto' => [
                UploadedFile::fake()->image('a.jpg'),
                UploadedFile::fake()->image('b.jpg'),
                UploadedFile::fake()->image('c.jpg'),
            ],
        ])
    );

    $response->assertSessionHas('warning');

    expect($invitation->galleries()->count())->toBe(10);
});

it('menyembunyikan fitur premium di undangan publik paket hemat', function () {
    $invitation = makePackageInvitation('hemat');

    $invitation->events()->create([
        'nama_acara' => 'Akad',
        'tanggal_waktu' => now()->addDay(),
        'lokasi_nama' => 'Masjid',
        'lokasi_alamat' => 'Jl. A',
    ]);
    $invitation->loveStories()->create(['judul' => 'Kisah Kami', 'tahun' => 2020, 'deskripsi' => 'Cerita.']);
    $invitation->galleries()->create(['foto_url' => 'galleries/a.jpg']);
    $invitation->digitalWallets()->create(['penyedia' => 'BCA', 'no_rekening' => '123', 'nama_pemilik' => 'Budi']);

    $response = $this->get(route('invitation.public', $invitation->slug));

    $response->assertOk()
        ->assertDontSee('Kisah Cinta')
        ->assertDontSee('Galeri Foto')
        ->assertDontSee('Kado Digital');
});

it('menampilkan fitur premium di undangan publik paket pro', function () {
    $invitation = makePackageInvitation('pro');

    $invitation->events()->create([
        'nama_acara' => 'Akad',
        'tanggal_waktu' => now()->addDay(),
        'lokasi_nama' => 'Masjid',
        'lokasi_alamat' => 'Jl. A',
    ]);
    $invitation->loveStories()->create(['judul' => 'Kisah Kami', 'tahun' => 2020, 'deskripsi' => 'Cerita.']);
    $invitation->galleries()->create(['foto_url' => 'galleries/a.jpg']);
    $invitation->digitalWallets()->create(['penyedia' => 'BCA', 'no_rekening' => '123', 'nama_pemilik' => 'Budi']);

    $response = $this->get(route('invitation.public', $invitation->slug));

    $response->assertOk()
        ->assertSee('Kisah Cinta')
        ->assertSee('Galeri Foto')
        ->assertSee('Kado Digital');
});
