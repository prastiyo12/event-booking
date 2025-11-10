
# 🎫 Event Booking System API — Laravel 10/11

A backend REST API for an event ticket booking system with role-based access control (Admin / Organizer / Customer).  
Built for a **technical interview backend assessment**.

---

## 🚀 Features

| Feature | Status |
|--------|--------|
| 🔐 Authentication (Laravel Sanctum) | ✅ |
| 👥 Role-based Access (Admin / Organizer / Customer) | ✅ |
| 🗂 Event CRUD (Organizer & Admin) | ✅ |
| 🎟 Ticket CRUD (Organizer & Admin) | ✅ |
| 🛒 Ticket Booking (Customer) | ✅ |
| 💳 Mock Payment Processing (`PaymentService`) | ✅ |
| 🚧 Prevent Double Booking (custom middleware) | ✅ |
| 🔔 Email Notification (Queue + Notification) | ✅ |
| ⚡ Event Caching | ✅ |
| 🧪 Feature + Unit Testing (≥ 85% coverage) | ✅ |
| 🧾 API Documentation + Postman Collection (Scribe v5.5) | ✅ |

---

## 🛠️ Tech Stack

- Laravel 10 / 11
- Laravel Sanctum (Token Authentication)
- Scribe (API Docs + Postman Collection)
- Queue Worker (Notifications)
- PHPUnit (Feature + Unit Tests)
- Database: MySQL / PostgreSQL / SQLite

---

## ⚙️ Project Setup

### 1. Clone Repository

```sh
git clone https://github.com/prastiyo12/event-booking.git
cd event-booking
```

### 2. Install Dependencies

```sh
composer install
```

### 3. Configure `.env`

```sh
cp .env.example .env
```

Update database config:

```
DB_CONNECTION=mysql
DB_DATABASE=event_booking
DB_USERNAME=root
DB_PASSWORD=
QUEUE_CONNECTION=database
```

### 4. Generate App Key

```sh
php artisan key:generate
```

---

## 🌱 Database Seeding (Important)

Run the migration and automatic sample data generation:

```sh
php artisan migrate:fresh --seed
```

Generated data:

| Data | Amount |
|------|--------|
| Admin Users | 2 |
| Organizers | 3 |
| Customers | 10 |
| Events | 5 |
| Tickets | 15 |
| Bookings | 20 |

### ✅ Sample Login Accounts

| Role | Email | Password |
|------|--------|----------|
| Admin | `admin1@example.com` | `password` |
| Admin | `admin2@example.com` | `password` |

To see Organizer and Customer accounts:

```sh
php artisan tinker
>>> User::where('role', 'organizer')->get(['id','email']);
>>> User::where('role', 'customer')->get(['id','email']);
```

---

## 🚀 Start Queue Worker (Required for payment + booking notification)

```sh
php artisan queue:work
```

---

## ▶️ Run Server

```sh
php artisan serve
```

API base URL:

```
http://localhost:8000/api
```

---

## 🔐 Authentication (Sanctum)

Flow:
1. Login via `/api/login`
2. Copy the returned token
3. Use token in `Authorization: Bearer <token>`

---

## 📄 API Documentation (Scribe)

Generate docs:

```sh
php artisan scribe:generate
```

Access docs in browser:

➡️ http://localhost:8000/docs

Scribe outputs:

| Output | Location |
|--------|----------|
| HTML Documentation | `public/docs/index.html` |
| Postman Collection | `public/docs/collection.json` |
| OpenAPI Spec | `public/docs/openapi.yaml` |

---

## ✅ Running Tests

Run all tests:

```sh
php artisan test
```

Minimum test coverage:

```sh
php artisan test --coverage --min=85
```

---

## 📂 Project Structure (Core components only)

```
app/
 ├── Http/
 │   ├── Controllers/
 │   └── Middleware/
 ├── Services/
 │   └── PaymentService.php
 └── Traits/
     └── CommonQueryScopes.php
```

---

## 🪪 License

MIT License

---

### ✅ Interview Notes

- Fully fulfills the assessment requirements (Authentication, RBAC, Booking, Payment, Queue, Caching, Testing)
- Auto-generated API documentation + Postman collection
- Database seeded with ready-to-use users and data
