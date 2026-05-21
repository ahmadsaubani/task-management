## Q & A

**Q : Apa perbedaan Route::get, Route::post, Route::put, dan Route::delete?**

**A :**  
- `Route::get` → untuk ambil data  
- `Route::post` → untuk tambah data  
- `Route::put` → untuk edit data  
- `Route::delete` → untuk hapus data  

---

**Q : Apa fungsi migration di Laravel?**

**A :**  
Migration itu untuk membuat dan mengatur tabel database.

---

**Q : Jelaskan perbedaan hasMany dan belongsTo ?**

**A :**  
`hasMany` mudahnya adalah 1 bapak punya banyak anak, `belongsTo` anak punya 1 Bapak.

---

**Q : Apa fungsi middleware?**

**A :**  
Middleware berfungsi untuk melakukan filtering atau pengecekan sebelum request lanjut ke proses berikutnya. Contoh paling umum adalah authentication, jadi ketika token tidak valid atau expired maka middleware akan memfilter dan menghentikan request tersebut.

---

**Q : Apa perbedaan request()->all() dan $request->validated()?**

**A :**  
`request()->all()` mengambil seluruh data yang dikirim pada request, sedangkan `$request->validated()` hanya mengambil data yang sudah lolos validasi.

---

**Q : Apa itu mass assignment dan kenapa perlu $fillable?**

**A :**  
Mass assignment itu proses mengisi banyak data sekaligus, contohnya menggunakan `create()` seperti:

```php
return self::create([
    'name' => $name,
    'email' => $email,
    'password' => Hash::make($password),
]);
```

Sedangkan `$fillable` digunakan untuk menentukan field apa saja yang boleh diisi secara mass assignment, biasanya dideclare di model untuk mencegah field yang tidak diinginkan ikut terisi.

---

**Q : Bagaimana cara mengambil data task milik user yang sedang login?**

**A :**

```php
Task::where('user_id', Auth::id())->first();
```

atau kalau di project ini saya biasanya simpan user login ke variable terlebih dahulu, jadi tinggal menggunakan:

```php
$user->id
```

---

**Q : Apa perbedaan find(), findOrFail(), dan where()->first()?**

**A :**  

`find()` mencari data berdasarkan id, jika tidak ada akan mengembalikan `null`.

`findOrFail()` mencari data berdasarkan id, jika tidak ada akan langsung melempar error `404`.

`where()->first()` digunakan untuk mencari data berdasarkan field tertentu, jadi tidak hanya berdasarkan id saja.

# Task Management API

## Requirements
- PHP >=8.2.0
- Composer
- Mysql

## Installation
- `composer install`
- `cp .env.example .env`
- sesuaikan konfigurasi `.env`
- `php artisan key:generate`
- `composer dump-autoload -o`
- `php artisan migrate --seed`
- `php artisan serve`

## API Documentation
(Postman Collection Attached on root project)

### Auth
- `POST /api/register`
- `POST /api/login`
- `POST /api/user/logout`
- `POST /api/user/refresh`

### Tasks
- `GET /api/tasks`
- `POST /api/tasks`
- `GET /api/tasks/{id}`
- `PUT /api/tasks/{id}`
- `DELETE /api/tasks/{id}`
