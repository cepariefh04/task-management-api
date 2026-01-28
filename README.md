# Simple Task Management API

Simple REST API untuk manajemen task dengan authentication berbasis token menggunakan Laravel.

## Cara Instalasi

### 1. Buat Proyek laravel baru

buat proyek di folder manapun

```bash
composer create-project laravel/laravel task-management-api
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Setup Environment

```bash
cp .env.example .env
```

Edit file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_management
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Run Migration

```bash
php artisan migrate
```

Jika database belum dibuat, maka Laravel akan membuatkannya ketika `php artisan migrate` dijalankan

```bash
php artisan migrate

   WARN  The database 'task_management' does not exist on the 'mysql' connection.

  Would you like to create it? (yes/no) [yes]
```

ketik `yes` untuk membuat database dengan nama `task_management` (nama database ini diambil dari .env DB_DATABASE)

Jika database berhasil dibuat, lanjutkan ke langkah selanjutnya, jika belum, pastikan database sudah benar-benar dibuat

### 7. Seed Database (Opsional)

Untuk membuat user default:

```bash
php artisan db:seed
```

User default:

- Email: `admin@example.com`
- Password: `password123`

### 6. Run Server

```bash
php artisan serve
```

Server akan berjalan di `http://127.0.0.1:8000` (atau `http://localhost:8000`)

> **Note:** Semua endpoint task membutuhkan token authentication.
>
> Header: `Authorization: Bearer secret-token-123`

#### 1. Get All Tasks (dengan Pagination)

```http
GET /api/tasks
GET /api/tasks?per_page=5
```

**Headers:**

```
Authorization: Bearer secret-token-123
```

**Response Success (200):**

```json
{
    "message": "Tasks retrieved successfully",
    "data": [
        {
            "id": 1,
            "title": "Complete project documentation",
            "description": "Write comprehensive API documentation",
            "status": "pending",
            "user_id": 1,
            "created_at": "2024-01-27T10:00:00.000000Z",
            "updated_at": "2024-01-27T10:00:00.000000Z",
            "user": {
                "id": 1,
                "name": "Admin User",
                "email": "admin@example.com"
            }
        }
    ],
    "pagination": {
        "current_page": 1,
        "per_page": 10,
        "total": 1,
        "last_page": 1
    }
}
```

#### 2. Get Task by ID

```http
GET /api/tasks/{id}
```

**Headers:**

```
Authorization: Bearer secret-token-123
```

**Response Success (200):**

```json
{
    "message": "Task retrieved successfully",
    "data": {
        "id": 1,
        "title": "Complete project documentation",
        "description": "Write comprehensive API documentation",
        "status": "pending",
        "user_id": 1,
        "created_at": "2024-01-27T10:00:00.000000Z",
        "updated_at": "2024-01-27T10:00:00.000000Z",
        "user": {
            "id": 1,
            "name": "Admin User",
            "email": "admin@example.com"
        }
    }
}
```

**Response Not Found (404):**

```json
{
    "message": "Task not found"
}
```

#### 3. Create Task

```http
POST /api/tasks
```

**Headers:**

```
Authorization: Bearer secret-token-123
Content-Type: application/json
```

**Request Body:**

```json
{
    "title": "New Task",
    "description": "Task description here",
    "status": "pending"
}
```

**Validation Rules:**

- `title`: required, string, max 255 characters
- `description`: optional, string
- `status`: optional, must be either "pending" or "done"

**Response Success (201):**

```json
{
    "message": "Task created successfully",
    "data": {
        "id": 2,
        "title": "New Task",
        "description": "Task description here",
        "status": "pending",
        "user_id": 1,
        "created_at": "2024-01-27T10:30:00.000000Z",
        "updated_at": "2024-01-27T10:30:00.000000Z"
    }
}
```

**Response Validation Error (400):**

```json
{
    "message": "Validation failed",
    "errors": {
        "title": ["The title field is required."],
        "status": ["The status field must be either pending or done."]
    }
}
```

#### 4. Update Task

```http
PUT /api/tasks/{id}
```

**Headers:**

```
Authorization: Bearer secret-token-123
Content-Type: application/json
```

**Request Body (Partial Update):**

```json
{
    "title": "Updated Task Title",
    "status": "done"
}
```

**Note:** Anda bisa update sebagian field saja (partial update).

**Response Success (200):**

```json
{
    "message": "Task updated successfully",
    "data": {
        "id": 1,
        "title": "Updated Task Title",
        "description": "Original description",
        "status": "done",
        "user_id": 1,
        "created_at": "2024-01-27T10:00:00.000000Z",
        "updated_at": "2024-01-27T11:00:00.000000Z"
    }
}
```

**Response Not Found (404):**

```json
{
    "message": "Task not found"
}
```

#### 5. Delete Task

```http
DELETE /api/tasks/{id}
```

**Headers:**

```
Authorization: Bearer secret-token-123
```

**Response Success (200):**

```json
{
    "message": "Task deleted successfully"
}
```

**Response Not Found (404):**

```json
{
    "message": "Task not found"
}
```

**Note:** Task akan di-soft delete (tidak benar-benar terhapus dari database).

---

## Testing

Jalankan unit test:

```bash
php artisan test
```

Atau dengan PHPUnit:

```bash
./vendor/bin/phpunit
```

---

## 📝 Contoh Request dengan Postman

### Import ke Postman

1. Buka Postman
2. Import > Raw Text
3. Copy dan paste collection berikut:

```json
{
    "info": {
        "name": "Task Management API",
        "schema": "https://schema.getpostman.com/json/collection/v2.1.0/collection.json"
    },
    "item": [
        {
            "name": "Auth",
            "item": [
                {
                    "name": "Login",
                    "request": {
                        "method": "POST",
                        "header": [
                            {
                                "key": "Content-Type",
                                "value": "application/json"
                            }
                        ],
                        "body": {
                            "mode": "raw",
                            "raw": "{\n  \"email\": \"admin@example.com\",\n  \"password\": \"password123\"\n}"
                        },
                        "url": {
                            "raw": "http://127.0.0.1:8000/api/login",
                            "protocol": "http",
                            "host": ["localhost"],
                            "port": "8000",
                            "path": ["api", "login"]
                        }
                    }
                }
            ]
        },
        {
            "name": "Tasks",
            "item": [
                {
                    "name": "Get All Tasks",
                    "request": {
                        "method": "GET",
                        "header": [
                            {
                                "key": "Authorization",
                                "value": "Bearer secret-token-123"
                            }
                        ],
                        "url": {
                            "raw": "http://127.0.0.1:8000/api/tasks",
                            "protocol": "http",
                            "host": ["localhost"],
                            "port": "8000",
                            "path": ["api", "tasks"]
                        }
                    }
                },
                {
                    "name": "Get Task by ID",
                    "request": {
                        "method": "GET",
                        "header": [
                            {
                                "key": "Authorization",
                                "value": "Bearer secret-token-123"
                            }
                        ],
                        "url": {
                            "raw": "http://127.0.0.1:8000/api/tasks/1",
                            "protocol": "http",
                            "host": ["localhost"],
                            "port": "8000",
                            "path": ["api", "tasks", "1"]
                        }
                    }
                },
                {
                    "name": "Create Task",
                    "request": {
                        "method": "POST",
                        "header": [
                            {
                                "key": "Authorization",
                                "value": "Bearer secret-token-123"
                            },
                            {
                                "key": "Content-Type",
                                "value": "application/json"
                            }
                        ],
                        "body": {
                            "mode": "raw",
                            "raw": "{\n  \"title\": \"New Task\",\n  \"description\": \"Task description\",\n  \"status\": \"pending\"\n}"
                        },
                        "url": {
                            "raw": "http://127.0.0.1:8000/api/tasks",
                            "protocol": "http",
                            "host": ["localhost"],
                            "port": "8000",
                            "path": ["api", "tasks"]
                        }
                    }
                },
                {
                    "name": "Update Task",
                    "request": {
                        "method": "PUT",
                        "header": [
                            {
                                "key": "Authorization",
                                "value": "Bearer secret-token-123"
                            },
                            {
                                "key": "Content-Type",
                                "value": "application/json"
                            }
                        ],
                        "body": {
                            "mode": "raw",
                            "raw": "{\n  \"status\": \"done\"\n}"
                        },
                        "url": {
                            "raw": "http://127.0.0.1:8000/api/tasks/1",
                            "protocol": "http",
                            "host": ["localhost"],
                            "port": "8000",
                            "path": ["api", "tasks", "1"]
                        }
                    }
                },
                {
                    "name": "Delete Task",
                    "request": {
                        "method": "DELETE",
                        "header": [
                            {
                                "key": "Authorization",
                                "value": "Bearer secret-token-123"
                            }
                        ],
                        "url": {
                            "raw": "http://127.0.0.1:8000/api/tasks/1",
                            "protocol": "http",
                            "host": ["localhost"],
                            "port": "8000",
                            "path": ["api", "tasks", "1"]
                        }
                    }
                }
            ]
        }
    ]
}
```

---

## 📊 HTTP Status Codes

| Status | Keterangan                           |
| ------ | ------------------------------------ |
| 200    | Success GET/PUT/DELETE               |
| 201    | Success POST (Created)               |
| 400    | Validation Error                     |
| 401    | Unauthorized (Token invalid/missing) |
| 404    | Data Not Found                       |

---

## 📄 License

MIT License

---

**Dibuat dengan ❤️ menggunakan Laravel 12**
