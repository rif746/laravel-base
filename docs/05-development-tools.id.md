# Alat Pengembangan & Generator

Dokumen ini mencakup generator kode kustom (perintah `domain:make` dkk), kustomisasi stub, dan strategi pengujian Pest PHP.

---

## 1. Perintah `domain:make`

Biar struktur folder Antigravity tetep rapi, **jangan pake perintah `make:` standar (kayak `make:model`) buat file Domain.** Pake perintah kustom `domain:make` biar kelasnya masuk ke namespace `app/Domains/` yang bener.

### Tanda Tangan (Signature)

```bash
php artisan domain:make {type} {domain} {name} [options]
```

### Argumen

* `type`: Jenis file yang mau dibuat. Lihat tabel di bawah untuk tipe yang terdaftar dan batasan yang diketahui.
* `domain`: Nama Domain-nya (misal, `Identity`, `Account`, `System`).
* `name`: Nama kelasnya. Bisa pake sub-direktori (misal, `Management/ProvisionNewUser`).

### Opsi

* `--factory`: Bikin factory database sekalian (buat Model).
* `--migration`: Bikin file migrasi database sekalian (buat Model).
* `--policy`: Bikin policy sekalian (buat Model).
* `--all`: Bikin factory, migrasi, dan policy sekaligus (buat Model).
* `--model=`: Menghubungkan Export yang dibuat dengan model Eloquent. Opsi ini tidak digunakan oleh tipe generator lainnya.

### Tipe Generator yang Terdaftar

| Tipe | Direktori Output | Auto-suffix | Catatan |
|---|---|---|---|
| `model` | `Models/` | — | Support `--factory`, `--migration`, `--policy`, `--all` |
| `action` | `Actions/` | — | |
| `dto` | `DTOs/` | — | Menghasilkan kelas `readonly` |
| `enum` | `Enums/` | — | |
| `event` | `Events/` | — | |
| `listener` | `Listeners/` | — | |
| `notification` | `Notifications/` | — | |
| `policy` | `Policies/` | — | |
| `scope` | `Scopes/` | — | Implement `Illuminate\Database\Eloquent\Scope` |
| `trait` | `Traits/` | — | |
| `query` | `Queries/` | — | Untuk pembacaan data yang kompleks dan read-only |
| `provider` | `Providers/` | — | |
| `relationship-provider` | `Providers/` | — | Siap pakai untuk binding `resolveRelationUsing()` lintas-domain |
| `view-provider` | `Providers/` | — | Siap pakai dengan contoh View Composer |
| `export` | `Exports/` | — | Support `--model=` |
| `integration` | `Integration/` | — | |
| `mapper` | `Integration/Mappers/` | `DataMapper` | Implement `DataPayloadMapper`; sub-direktori tetap |
| `mailable` | `Mail/` | — | |
| `input-schema` | `Support/Schemas/` | — | Sudah terdaftar di command, tetapi generator gagal karena `input-schema.stub` belum tersedia. |

---

## 2. Perintah `domain:datatable`

Menghasilkan class service Yajra DataTable di dalam `app/Http/DataTables/{Domain}/` dan index Blade view di dalam `resources/views/pages/{domainLower}/{pluralCapability}/`.

### Signature

```bash
php artisan domain:datatable {name} {domain} [--model=]
```

---

## 3. Perintah `domain:make-page`

Menghasilkan Blade view atau komponen Livewire modal yang terpadu di dalam `resources/views/pages/{domainLower}/{capabilityLower}/`.

### Signature

```bash
php artisan domain:make-page {domain} {capability} {name} [--modal]
```

* Gunakan `--modal` untuk menghasilkan "Lightning Component" (⚡) yang mencakup class PHP dan Blade view di direktori yang sama.

---

## 4. Perintah `domain:new`

Perintah ini bakal bikin struktur domain baru dan otomatis nyediain `ServiceProvider` utama (udah ada trait `RegistersDomainEvents`) dan `RelationshipServiceProvider` (khusus buat mapping `Model::resolveRelationUsing()`), terus otomatis didaftarin ke `bootstrap/providers.php`.

### Signature

```bash
php artisan domain:new {domain}
```

---

## 5. Pemeriksaan Terjemahan (`lang:check`)

Perintah `lang:check` memindai file aplikasi, route, dan view untuk mencari key terjemahan, lalu membandingkannya dengan file locale yang dipilih.

```bash
php artisan lang:check [locale] [options]
```

* Secara default, perintah melaporkan key yang dipakai di kode tetapi belum ada di file locale. Gunakan `--fix` untuk menambahkan nilai placeholder; `--dry-run` menampilkan perubahan tanpa menulis file. `--mark=TODO` memberi awalan `TODO` pada nilai placeholder yang dibuat oleh `--fix`.
* Gunakan `--unused` untuk melaporkan key yang didefinisikan tetapi tidak dipakai, atau `--purge` untuk menghapusnya. Karena `--purge` mengubah file terjemahan, tinjau dulu dengan `--dry-run`.
* Gunakan `--all-locales` untuk memproses semua locale dan `--skip=path` untuk mengecualikan path tambahan. `--force` melewati konfirmasi sebelum menulis file.
* Gunakan `--ai` untuk menampilkan prompt yang bisa disalin agar AI membuat terjemahan untuk key yang belum ada. Saat memakai `--purge`, key terjemahan JSON tidak dihapus kecuali `--include-json` ditambahkan; gunakan opsi ini dengan hati-hati karena string yang dipakai paket vendor tidak terdeteksi. `--include-json` hanya valid bersama `--purge`.

Contoh: `php artisan lang:check id --unused --dry-run` menampilkan pratinjau key tidak terpakai untuk Bahasa Indonesia.
Contoh: `php artisan lang:check id --all-locales --ai` menampilkan prompt AI untuk terjemahan yang belum ada.

---

## 6. Tujuan & Penggunaan Domain Providers

Biar logika bisnis nggak kecampur sama urusan tampilan atau relasi antar-domain, setiap modul domain pake hierarki Service Provider bertingkat:

1. **`{Domain}ServiceProvider`**: Pintu masuk utama domain. Pake trait `RegistersDomainEvents` buat mapping event lokal. Provider ini juga yang nendaftarin provider internal di bawahnya (kayak `RelationshipServiceProvider` dan `ViewServiceProvider`).
2. **`RelationshipServiceProvider`**: Khusus buat nanganin relasi lintas-domain secara dinamis pake `Model::resolveRelationUsing()`. Ini biar nggak ada ketergantungan yang kaku antar domain pas proses compile.
3. **`ViewServiceProvider`**: Khusus buat urusan tampilan (View Composers) biar nggak ngotorin logika domain utama. Udah didaftarin otomatis di ServiceProvider utama domain. Kalo belum ada, bisa bikin lewat generator:
   ```bash
   php artisan domain:make view-provider {domain} ViewServiceProvider
   ```
   Di dalem method `boot()`, tinggal daftarin view composer kustom kamu:
   ```php
   View::composer('components.layouts.sidebar', function ($view) {
       $view->with('navigationItems', [ ... ]);
   });
   ```

---

## 7. Custom Stub (Template Kode)

Semua template `domain:make` ada di folder `app/Console/stubs/domain-make/` dalam bentuk file `.stub`. Kamu bebas edit file-file ini kalo mau ngerubah *boilerplate* default-nya biar makin pas sama kebutuhan proyekmu.

---

## 8. Strategi Pengujian (Testing) Pest PHP

Kita pake [Pest PHP](https://pestphp.com) buat ngetes kode. Silakan cek [TESTING.md](../TESTING.md) buat referensi perintah cepat.

### Menjalankan Tes

| Perintah | Deskripsi |
|---|---|
| `composer test` | Jalanin semua tes. |
| `php artisan test --testsuite=Feature` | Jalanin tes Feature aja. |
| `php artisan test --testsuite=Unit` | Jalanin tes Unit aja. |
| `php artisan test --testsuite=Architecture` | Jalanin tes integritas arsitektur. |
| `php artisan test tests/Feature/Identity/LoginTest.php` | Jalanin file tes spesifik. |
| `php artisan test --filter=test_user_can_login` | Jalanin tes berdasarkan nama spesifik. |

### Struktur Direktori Pengujian

Tes mengikuti struktur direktori ketat yang mencerminkan arsitektur berbasis domain:

- `tests/Feature/`: Fitur aplikasi tingkat tinggi. Berinteraksi dengan aplikasi layaknya user (permintaan HTTP, komponen Livewire, dsb).
- `tests/Unit/`: Logika tingkat rendah, helper, dan logika spesifik domain yang harus cepat tanpa dependensi eksternal.
- `tests/Architecture/`: Memastikan integritas Modular Monolith (misal, Domain tidak boleh mengimpor dari HTTP).

### Menulis Tes Domain

Pas ngetes fitur Domain baru, buat file tes yang sesuai di direktori `tests/Feature/` atau `tests/Unit/`.

**Contoh:** Kalau kamu buat `app/Domains/Identity/Actions/CreateUser.php`, bikin tes di `tests/Unit/Domains/Identity/Actions/CreateUserTest.php`.

### Tes Event

```php
use App\Domains\Identity\Events\UserLoggedIn;
use Illuminate\Support\Facades\Event;

it('dispatches the user logged in event', function () {
    Event::fake();

    // Lakukan aksi
    $this->post('/login', [...]);

    Event::assertDispatched(UserLoggedIn::class);
});
```

### Tes Job

```php
use App\Domains\System\Jobs\NotifyExportReady;
use Illuminate\Support\Facades\Queue;

it('queues the export notification job', function () {
    Queue::fake();

    // Lakukan aksi
    // ...

    Queue::assertPushed(NotifyExportReady::class);
});
```

### Tes Notifikasi

```php
use App\Domains\Identity\Notifications\WelcomeNotification;
use Illuminate\Support\Facades\Notification;

it('sends a welcome notification', function () {
    Notification::fake();

    // Lakukan aksi
    // ...

    Notification::assertSentTo($user, WelcomeNotification::class);
});
```

### Mocking Injected Services

Buat service atau class yang di-inject lewat Dependency Injection, gunakan `mock()` atau `spy()`:

```php
use App\Domains\System\Integration\ExternalApiService;

it('uses the external api service', function () {
    $this->mock(ExternalApiService::class, function ($mock) {
        $mock->shouldReceive('call')
            ->once()
            ->andReturn(['status' => 'success']);
    });

    // Jalankan kode
});
```

### Aturan Arsitektur

Tes arsitektur ini mencegah "spaghetti code." Aturan utama ada di `tests/Architecture/`:

- **Isolasi Layer:** Direktori `Domains/` tidak boleh mengimpor apapun dari `Http/` atau `Livewire/`.
- **Debugging:** Pastikan panggilan `dd()` atau `dump()` tidak ter-commit ke repository.

### Praktik Terbaik (Best Practices)

- **Tes Perilaku, Bukan Implementasi:** Fokus pada apa yang dilakukan kode, bukan bagaimana cara kerjanya.
- **Tes Cepat:** Tes Unit harus selesai dalam hitungan milidetik.
- **Gunakan Factories:** Pake factory model Laravel buat bikin data tes dibandingin bikin data record manual.
- **Mock Service Eksternal:** Pake DI dan antarmuka untuk me-mock panggilan API eksternal.
- **Gunakan `Event::fake()`, `Queue::fake()`, `Notification::fake()`** buat memisahkan (isolate) side effects pada semua tes Feature.
