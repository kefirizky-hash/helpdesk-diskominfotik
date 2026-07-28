# Dokumentasi RoleMiddleware

## Deskripsi

RoleMiddleware adalah middleware untuk membatasi akses halaman berdasarkan 3 role/level pengguna:

- **admin**: Administrator sistem
- **teknisi**: Teknisi dukungan
- **user**: Pengguna biasa

## Cara Penggunaan

### 1. Untuk satu role tertentu

```php
Route::get('/admin-only', 'AdminController@index')->middleware('role:admin');
```

### 2. Untuk multiple roles

```php
Route::get('/support-area', 'SupportController@index')->middleware('role:teknisi,admin');
```

### 3. Untuk semua user yang login

```php
Route::get('/dashboard', 'DashboardController@index')->middleware('role:admin,teknisi,user');
```

### 4. Dalam Route Group

```php
Route::group(['middleware' => 'role:admin,teknisi'], function () {
    Route::get('/reports', 'ReportController@index');
    Route::get('/settings', 'SettingController@index');
});
```

### 5. Kombinasi dengan middleware lainnya

```php
Route::get('/secure-page', 'SecureController@index')
    ->middleware('auth')
    ->middleware('role:admin,teknisi');
```

## Perilaku Middleware

1. **User belum login**: Redirect ke halaman login
2. **User login dengan role sesuai**: Akses diterima
3. **User login dengan role tidak sesuai**: Error 403 (Unauthorized)
4. **Tidak ada role yang ditentukan**: Semua user yang login dapat akses

## Contoh Implementasi di Route

```php
// Route untuk Admin saja
Route::group(['middleware' => 'role:admin'], function () {
    Route::resource('users', 'UserController');
    Route::resource('access-groups', 'AccessGroupController');
    Route::resource('levels', 'LevelController');
});

// Route untuk Admin dan Teknisi
Route::group(['middleware' => 'role:admin,teknisi'], function () {
    Route::get('/tickets', 'TicketController@index');
    Route::post('/tickets/{id}/resolve', 'TicketController@resolve');
});

// Route untuk User, Teknisi, dan Admin
Route::group(['middleware' => 'role:admin,teknisi,user'], function () {
    Route::get('/dashboard', 'DashboardController@index');
    Route::get('/profile', 'ProfileController@show');
});
```

## Level Codes yang Tersedia

Pastikan level codes di database sesuai dengan:

- `admin`: Role Administrator
- `teknisi`: Role Teknisi
- `user`: Role User

Jika Anda memiliki level codes yang berbeda, sesuaikan dengan kode level di database Anda.
