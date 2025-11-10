# 🎫 Event Booking System API (Laravel 10/11)

Backend REST API untuk sistem pemesanan tiket event dengan role-based access (Admin / Organizer / Customer).  
Dibangun sesuai kebutuhan **technical assessment backend**.

---

## 🚀 Features

| Fitur | Status |
|--------|--------|
| 🔐 Authentication (Laravel Sanctum) | ✅ |
| 👥 Role-based Access (Admin / Organizer / Customer) | ✅ |
| 🗂 Event CRUD (Organizer & Admin) | ✅ |
| 🎟 Ticket CRUD (Organizer & Admin) | ✅ |
| 🛒 Booking tickets (Customer) | ✅ |
| 💳 Mock Payment (`PaymentService`) | ✅ |
| 🚧 Prevent Double Booking (Custom Middleware) | ✅ |
| 🔔 Email Notification + Queue (Booking Confirmed) | ✅ |
| ⚡ Event List Caching | ✅ |
| 🧪 Automated testing (Feature + Unit ≥85% coverage) | ✅ |
| 🧾 Auto Docs + Postman Collection (Scribe v5.5) | ✅ |

---

## 🛠️ Tech Stack

- **Laravel 10 / 11**
- **Laravel Sanctum** — API Authentication
- **Scribe v5.5** — API documentation + Postman generation
- **Queue + Notification** (Database queue)
- **PHPUnit** — automated tests (Feature & Unit)
- **MySQL / PostgreSQL / SQLite compatible**

---

## ⚙️ Setup Project

### 1. Clone repository

```bash
git clone https://github.com/your-user/event-booking-api.git
cd event-booking-api
```

### 2. Install dependencies

```bash
composer install
```

### 3. Copy file `.env`

```bash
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

### 4. Generate application key

```bash
php artisan key:generate
```

### 5. Jalankan migration + seeder

```bash
php artisan migrate --seed
```

Seeder akan otomatis membuat:

| Data | Jumlah |
|------|--------|
| Admin | 2 users |
| Organizer | 3 users |
| Customer | 10 users |
| Event | 5 records |
| Ticket | 15 records |
| Booking + Payment | 20 records |

### 6. Jalankan Worker Queue (untuk notifikasi email)

```bash
php artisan queue:work
```

### 7. Jalankan server

```bash
php artisan serve
```

API siap diakses:

```
http://localhost:8000/api
```

---

## 🔐 Authentication — Bearer Token (Sanctum)

Flow:

1. `POST /api/register`
2. `POST /api/login`
3. Response login berisi token → gunakan sebagai Bearer Token

Header:

```
Authorization: Bearer <token>
```

---

## 📄 API Documentation (Scribe v5.5)

Generate dokumentasi:

```bash
php artisan scribe:generate
```

Dokumen tersedia di browser:

👉 http://localhost:8000/docs

Output Scribe:

| Output | Lokasi |
|--------|--------|
| ✅ HTML Documentation | `public/docs/index.html` |
| ✅ Postman Collection (auto generated) | `public/docs/collection.json` |
| ✅ OpenAPI Spec (compatible Swagger) | `public/docs/openapi.yaml` |

---

## 🧪 Automated Testing

Jalankan semua test:

```bash
php artisan test
```

Dengan target coverage ≥ 85%:

```bash
php artisan test --coverage --min=85
```

Tests tersedia pada:

```
tests/Feature/AuthFeatureTest.php
tests/Feature/EventFeatureTest.php
tests/Feature/BookingPaymentFeatureTest.php
tests/Unit/PaymentServiceTest.php
```

---

## 👤 Roles & Permission Logic

| Role | Permissions |
|------|-------------|
| **Admin** | full access |
| **Organizer** | manage events/tickets they created |
| **Customer** | booking & manage own bookings only |

---

## 📂 Main Structure (highlight)

```
app/
 ├── Http/
 │   ├── Controllers/
 │   │   ├── AuthController.php
 │   │   ├── EventController.php
 │   │   ├── TicketController.php
 │   │   ├── BookingController.php
 │   │   └── PaymentController.php
 │   └── Middleware/
 │       ├── RoleMiddleware.php
 │       └── PreventDoubleBooking.php
 ├── Services/
 │   └── PaymentService.php
 └── Traits/
     └── CommonQueryScopes.php
```

---

## 🪪 License

MIT License.

---

### ✉️ Notes

- Postman Collection otomatis tersedia setelah menjalankan Scribe.
- Role default user = `customer` (jika register tanpa input role).

> ⚡ System siap dibuktikan dengan demo via Postman atau Swagger UI.
