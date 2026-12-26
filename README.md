# Bitebox – Food Ordering Backend API

Bitebox is a backend-focused food ordering application developed using Laravel 12 and MySQL. It provides RESTful APIs for user authentication, admin authentication, category management and product management.

The project focuses on backend development, API architecture, authentication, authorization, database operations and API testing.

## 🚀 Technology Stack

| Category | Technology |
|---|---|
| Programming Language | PHP |
| Backend Framework | Laravel 12 |
| Database | MySQL |
| API Architecture | REST API |
| API Testing | Postman |
| Version Control | Git & GitHub |
| Code Editor | VS Code |

## ✨ Backend Features

### 1. Authentication & Authorization

- User Registration
- User Login
- Admin Login
- Role-Based Access Control
- Protected API Routes
- Authentication Token Handling

### 2. Category Management (CRUD)

- Create Category
- Retrieve All Categories
- Retrieve Single Category
- Update Category
- Delete Category

### 3. Product Management (CRUD)

- Create Product
- Retrieve All Products
- Retrieve Single Product
- Update Product
- Delete Product

## 🔌 REST API Development & Testing

All backend APIs are developed using Laravel 12 and tested using Postman.

**API Testing Coverage:**

- User Registration API
- User Login API
- Admin Login API
- Category CRUD APIs
- Product CRUD APIs
- Protected API Endpoints
- Authentication and Authorization Testing

### Postman API Collection

The exported Postman collection is included in the `docs/` directory.

**Collection File:**

`docs/Bitebox.postman_collection.json`

Import this collection into Postman to explore and test the available API endpoints.

## 📁 Project Structure

```text
bitebox/
│
├── backend/
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── public/
│   ├── resources/
│   ├── routes/
│   ├── storage/
│   ├── tests/
│   ├── .env.example
│   └── composer.json
│
├── docs/
│   └── Bitebox.postman_collection.json
│
├── README.md
└── .gitignore
```

## ⚙️ Installation & Setup

### 1. Clone the Repository

```bash
git clone https://github.com/rashid1012/bitebox.git

cd bitebox
```

### 2. Navigate to Backend

```bash
cd backend
```

### 3. Install Dependencies

```bash
composer install
```

### 4. Environment Configuration

Create your `.env` file using the example configuration:

```bash
copy .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 5. Database Configuration

Configure your MySQL database credentials in the `.env` file.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bitebox
DB_USERNAME=root
DB_PASSWORD=
```

Create the database in MySQL before running migrations.

### 6. Run Database Migrations

```bash
php artisan migrate
```

### 7. Start the Development Server

```bash
php artisan serve
```

Backend API will be available at:

`http://127.0.0.1:8000`

## 🧪 API Testing with Postman

1. Start the Laravel development server.
2. Open Postman.
3. Import `docs/Bitebox.postman_collection.json`.
4. Configure the API base URL.
5. Configure authentication token variables where required.
6. Execute the API requests and verify responses.

## 🔐 Security

- Environment variables and sensitive credentials are excluded from version control.
- Authentication tokens are not committed to the repository.
- Protected API routes require valid authentication.
- Admin access is protected through backend authorization.

## 📌 Project Status

| Module | Status |
|---|---|
| Laravel 12 Backend Setup | Completed |
| User Registration & Login | Completed |
| Admin Authentication | Completed |
| Role-Based Authorization | Completed |
| Category CRUD APIs | Completed |
| Product CRUD APIs | Completed |
| Postman API Testing | Completed |

## 🎯 Project Objective

Bitebox is a portfolio project focused on developing practical backend development skills using PHP and Laravel.

The project demonstrates hands-on experience with REST API development, authentication, authorization, MySQL database management, CRUD operations and API testing using Postman.

---

**Project Name:** Bitebox  
**Backend Framework:** Laravel 12  
**Database:** MySQL  
**API Testing Tool:** Postman  
**Developer:** Rashid