# 🎫 Event Booking System – RECTEM

This is a Laravel-based **Event Booking System** built for **Redeemers College of Technology and Management (RECTEM)**. It simplifies the process of organizing, promoting, and managing events within the institution. Users can browse upcoming events, book tickets, and receive digital confirmations, while administrators manage event listings and bookings through a dedicated dashboard.

---

## 📌 Table of Contents

-   [About the Project](#about-the-project)
-   [Features](#features)
-   [Tech Stack](#tech-stack)
-   [Installation](#installation)
-   [Usage](#usage)
-   [Screenshots](#screenshots)
-   [Future Improvements](#future-improvements)
-   [Contributing](#contributing)
-   [License](#license)

---

## 🧾 About the Project

This Event Booking System was developed for RECTEM to automate manual event registration processes. It supports:

-   Public event listing and registration
-   Ticket booking with QR code support
-   Admin panel for event creation, booking monitoring, and ticket validation

---

## 🚀 Features

-   🗓️ View Upcoming and Past Events
-   📝 User Registration & Login
-   🎟️ Book Digital Tickets (with QR codes)
-   📧 Email Notifications for Bookings
-   🧾 Ticket Validation by QR Scanner
-   📊 Admin Dashboard for Event Management
-   🔍 Search & Filter Events

---

## 🛠 Tech Stack

-   **Backend**: Laravel 10+
-   **Database**: MySQL
-   **Frontend**: Blade Templates / Bootstrap / Vue.js (optional)
-   **Authentication**: Laravel Breeze / Sanctum
-   **Extras**:
    -   QR Code Generator Package (e.g., `simple-qrcode`)
    -   Laravel Notifications (email)
    -   Laravel Excel (optional for reports)

---

## 🧰 Installation

### 1. Clone the Repository

```bash
git clone https://github.com/blessing/rectem-event-booking.git
cd rectem-event-booking
```

### 2. Install Dependencies

```bash
composer install
npm install
npm run dev
```

### 3. Configure Environment

Duplicate `.env.example` and update `.env`:

```bash
cp .env.example .env
```

Set your database and mail credentials:

```
DB_DATABASE=rectem_events
DB_USERNAME=root
DB_PASSWORD=yourpassword
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mail_username
MAIL_PASSWORD=your_mail_password
```

### 4. Generate App Key & Run Migrations

```bash
php artisan key:generate
php artisan migrate
```

### 5. Start the Server

```bash
php artisan serve
```

---

## 💡 Usage

1. Register or log in.
2. Browse the list of upcoming events.
3. Click "Book Ticket" and receive confirmation with QR code.
4. Admins can manage events and validate tickets.

---

## 🌱 Future Improvements

-   Online payment integration (Paystack/Flutterwave)
-   SMS reminders
-   Mobile-friendly ticket wallet
-   Attendance analytics
-   Role-based access control

---

## 🤝 Contributing

Pull requests are welcome. For major changes, please open an issue to discuss what you’d like to change.

---

## 📄 License

This project is open-source and available under the [MIT License](LICENSE).
