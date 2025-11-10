
# 🎫 Event Booking System API — Laravel 10/11

Backend REST API untuk sistem pemesanan tiket event dengan role-based access (Admin / Organizer / Customer).  
Dibangun untuk memenuhi **technical test backend interview**.

---

## 🚀 Features

| Feature | Status |
|--------|--------|
| 🔐 Authentication (Laravel Sanctum) | ✅ |
| 👥 Role-based Access (Admin / Organizer / Customer) | ✅ |
| 🗂 Event CRUD (Organizer & Admin) | ✅ |
| 🎟 Ticket CRUD (Organizer & Admin) | ✅ |
| 🛒 Booking tickets (Customer) | ✅ |
| 💳 Mock Payment (`PaymentService`) | ✅ |
| 🚧 Prevent Double Booking (Middleware) | ✅ |
| 🔔 Booking Notification + Queue | ✅ |
| ⚡ Event Caching | ✅ |
| 🧪 Feature + Unit Tests (≥85% Coverage) | ✅ |
| 🧾 API Docs + Postman Collection (Scribe v5.5) | ✅ |

---

## 🛠️ Tech Stack

- Laravel 10 / 11
- Laravel Sanctum — Token authentication
- Scribe — API Documentation + Postman generation
- Queue Worker — Notification & async job
- PHPUnit — Feature & Unit testing
- MySQL / PostgreSQL / SQLite

---

## ⚙️ Setup Project

### 1. Clone Repository

```sh
git clone https://github.com/prastiyo12/event-booking.git
cd event-booking
```

### 2. Install Dependencies

```sh
composer install
```

### 3. Persiapkan `.env`

```sh
cp .env.example .env
```

Edit konfigurasi database di `.env`:

```
DB_CONNECTION=mysql
DB_DATABASE=event_booking
DB_USERNAME=root
DB_PASSWORD=
QUEUE_CONNECTION=database
```

### 4. Generate app key

```sh
php artisan key:generate
```

---

## 🧠 Seeder (IMPORTANT)

Generate semua data (Admin, Organizer, Customer, Event, Ticket, Booking):

```sh
php artisan migrate:fresh --seed
```

Seeder menghasilkan otomatis:

| Data | Jumlah |
|------|--------|
| Admin | 2 |
| Organizer | 3 |
| Customer | 10 |
| Event | 5 |
| Ticket | 15 |
| Booking | 20 |

### ✅ Sample Login Accounts

| Role | Email | Password |
|------|--------|----------|
| Admin | admin1@example.com | password |
| Admin | admin2@example.com | password |

Untuk melihat akun organizer & customer:

```sh
php artisan tinker
>>> User::where('role', 'organizer')->get(['id','email']);
>>> User::where('role', 'customer')->get(['id','email']);
```

---

## 🚀 Run Queue Worker (untuk Notification)

```sh
php artisan queue:work
```

---

## ▶️ Jalankan Server

```sh
php artisan serve
```

API tersedia pada:

```
http://localhost:8000/api
```

---

## 🔐 Authentication (Sanctum)

Flow:

1. Login
2. Copy token dari response
3. Klik **Authorize** di Scribe Docs

---

## 📄 API Docs (Scribe)

Generate docs:

```sh
php artisan scribe:generate
```

Docs tersedia di:

➡️ http://localhost:8000/docs

---

## ✅ Testing

Jalankan semua test:

```sh
php artisan test
```

Coverage minimal:

```sh
php artisan test --coverage --min=85
```

---

## 📂 Struktur Utama

```
app/
 ├── Http/Controllers/
 ├── Http/Middleware/
 ├── Services/PaymentService.php
 └── Traits/CommonQueryScopes.php
```

---

## 🪪 License

MIT
