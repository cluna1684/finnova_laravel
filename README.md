# FinNova - Hybrid Laravel API (MySQL & MongoDB)

FinNova Laravel 1.0 is a high-performance RESTful API built with Laravel Framework that features a unique hybrid database architecture. It allows for seamless switching between **MySQL** (Relational) and **MongoDB** (NoSQL) without requiring changes to the business logic or model code just by modifying the .env file.

## 🚀 Key Features

- **Hybrid Database Support:** Switch between MySQL and MongoDB simply by updating your `.env` file.
- **Dynamic Eloquent Models:** Uses a custom `BaseModel` pattern to handle inheritance from either standard Eloquent or MongoDB Eloquent at runtime.
- **RESTful API:** Complete CRUD operations for Clients and Documents.
- **Isolated Configuration:** Custom environment variable prefixing (`FINNOVA_`) to prevent collisions with system-level database settings.
- **Polymorphic Relationships Ready:** Designed to handle complex document-to-client associations.

## 🛠 Tech Stack

- **Framework:** Laravel 11
- **Primary Databases:** MySQL & MongoDB
- **PHP Version:** ^8.3
- **Drivers:** `mongodb/laravel-mongodb`

## 📋 Prerequisites

Before you begin, ensure you have the following installed:
- PHP 8.3 or higher
- Composer
- MySQL Server
- MongoDB Server
- PHP MongoDB Extension (`php_mongodb.dll` or `mongodb.so`)

## ⚙️ Installation & Setup

1. **Clone the repository:**
   ```bash
   git clone https://github.com/cluna1684/finnova_laravel.git
   cd finnovalarevel
   ```

2. **Install dependencies:**
   ```bash
   composer install
   npm install
   php artisan install:api
   ```

3. **Configure Environment:**
   Copy the `.env.example` to `.env` and configure your database settings.

   ```env
   # --- DATABASE TOGGLE ---
   FINNOVA_DB_CONNECTION=mongodb # Set to 'mysql' or 'mongodb'

   # --- MYSQL CONFIG ---
   FINNOVA_MYSQL_HOST=127.0.0.1
   FINNOVA_MYSQL_PORT=3306
   FINNOVA_MYSQL_DATABASE=finnovadb
   FINNOVA_MYSQL_USERNAME=root
   FINNOVA_MYSQL_PASSWORD=

   # --- MONGODB CONFIG ---
   FINNOVA_MONGODB_HOST=127.0.0.1
   FINNOVA_MONGODB_PORT=27017
   FINNOVA_MONGODB_DATABASE=finnovadb
   ```

4. **Generate App Key:**
   ```bash
   php artisan key:generate
   ```

5. **Generate Migration files:**
   ```bash
   php artisan make:migration create_clients_table

   php artisan make:migration create_documents_table
   ```

6. **Run Migrations (for MySQL):**
   ```bash
   php artisan migrate
   ```

7. **Start the server:**
   ```bash
   php artisan serve

   npm run dev
   ```

## 📂 Project Architecture: The Switcher

The project uses a `BaseModel` to dynamically determine which Eloquent class to extend based on the active connection. This allows your models to be database-agnostic.

```php
// app/Models/BaseModel.php
if (config('database.default') === 'mongodb') {
    abstract class BaseModel extends MongoModel {}
} else {
    abstract class BaseModel extends Eloquent {}
}
```

## 📡 API Endpoints

### Clients
| Method | Endpoint | Description |
| --- | --- | --- |
| GET | `/api/clients` | List all clients |
| POST | `/api/clients` | Create a new client |
| GET | `/api/clients/{id}` | Get client details |
| PUT | `/api/clients/{id}` | Update client (Full) |
| PATCH | `/api/clients/{id}` | Update client (Partial) |
| DELETE | `/api/clients/{id}` | Delete a client |

### Documents
| Method | Endpoint | Description |
| --- | --- | --- |
| GET | `/api/documents` | List all documents |
| POST | `/api/documents` | Create a new document |
| GET | `/api/documents/{id}` | Get document details |
| PUT | `/api/documents/{id}` | Update document (Full) |
| PATCH | `/api/documents/{id}` | Update document (Partial) |
| DELETE | `/api/documents/{id}` | Delete a document |

## 📧 POST body example

Post Body to Create Clients
```json
{
  "name": "John Doe",
  "email": "b@123.com",
  "phone": "1234567890",
  "address": "Av 1",
  "city": "CDMX",
  "state": "MX",
  "zip": "1234",
  "country": "MX"
}
```


Post Body to Create Documents
```json
{
    "name": "Service Agreement",
    "description": "Standard service agreement for new clients",
    "file_name": "service_agreement_v1.pdf",
    "file_path": "/storage/documents/service_agreement_v1.pdf",
    "file_type": "application/pdf",
    "file_size": "204800",
    "client_type": "User",
    "client_id": 1
}
```

## 🧠 Challenges

### 1. Initial Mysql Configuration
System was initialized with a MySQL Configuration, it was required to migrate to MongoDB
*   **Solution**: Configuration file in the `.env` file was updated and added a adaptive script according to current database type on the `database.php` file. A seamless and easy way of switching from MySQL to MongoDB was implemented now, the system is both DBMS compatible

### 2. Software version compatibility
Initially working with the most recent version of PHP, Laravel and Composer
*   **Solution**: Laravel and PHP Version was 8.5 (mongoDB Library was not compatible) It was required to downgrade to PHP 8.3 and refactor the libraries and dependencies for PHP, composer and Laravel

### 3. Learning Curve
First time using MongoDB
*   **Solution**: Strategy created to implement the requirement seamelessly, first desing and crate the project using MySQL and then when the systems was stable migrate having a mongoDB usage crash course and the help of AI tools

### 4. OS Compatibility
Windows and Unix based system work differently in practice
*   **Solution**: Commands for laravel like `composer run dev` are not compatible with Windows environment only Unix systems, it was required to adapt and use the commands mentioned above


## 📄 License

Distributed under the MIT License. See `LICENSE` for more information.

## ✒️ Author
Developed by **Carlos Jonathan Luna Vargas**, Software Architect.
