# 🏨 Advanced Hotel Booking API

A robust and secure RESTful API built with Laravel for managing hotel bookings. This project demonstrates advanced backend concepts including database transactions, race condition prevention, nested eager loading, and API authentication.

## ✨ Key Features

* **🔒 Authentication:** Secure API endpoints using Laravel Sanctum.
* **🏢 Hotel & Room Management:** Full CRUD operations for hotels and rooms.
* **🛡️ Race Condition Prevention:** Utilizes Database Transactions and `lockForUpdate()` to prevent double-booking of the same room at the exact same time.
* **🌲 Nested Eager Loading:** Efficiently retrieves nested relational data (Booking -> Room -> Hotel) avoiding the N+1 query problem.
* **🖼️ Media Handling:** Secure image upload functionality for hotel profiles using Laravel Storage.
* **🔍 Dynamic Filtering:** Advanced search functionality allowing users to filter hotels by location, rating, etc.
* **🧪 Mock Data:** Includes Factories and Seeders to quickly populate the database for testing.

## 🛠️ Technologies Used
* **Framework:** Laravel
* **Language:** PHP
* **Database:** MySQL
* **Authentication:** Laravel Sanctum

## 🚀 How to Run the Project

1. **Clone the repository:**
   ```bash
   git clone [https:/AbdallahAboelhamd/github.com//hotel-booking.git](https://github.com/AbdallahAboelhamd/hotel-booking.git)
Install dependencies:

Bash
composer install
Environment Setup:

Copy .env.example to .env.

Configure your database credentials in the .env file.

Generate App Key:

Bash
php artisan key:generate
Storage Link (For Images):

Bash
php artisan storage:link
Run Migrations & Seeders (Important):
This will create the tables and populate the database with a test user, 10 hotels, and 5 rooms per hotel.

Bash
php artisan migrate:fresh --seed
Test User Email: test@test.com

Test User Password: 12345678

Start the local server:

Bash
php artisan serve
🗂️ Postman Collection
To test the API endpoints, import the provided Postman collection located in the root directory:
Hotel-Booking-API.postman_collection.json