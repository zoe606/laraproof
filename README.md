# User API

REST API for user management built with Laravel 12.

## Quick Start

```bash
composer run setup
```

Or manually:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## API Endpoints

| Method | Endpoint | Auth | Description |
|--------|----------|------|-------------|
| POST | `/api/login` | No | Authenticate and get token |
| POST | `/api/logout` | Yes | Revoke current token |
| POST | `/api/users` | No | Create user |
| GET | `/api/users` | Optional | List users (paginated) |

### Authentication

#### POST /api/login

Request:
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

Response:
```json
{
  "message": "Login successful",
  "data": {
    "user": { "id": 1, "email": "john@example.com", "name": "John Doe", "role": "user" },
    "token": "1|abc123..."
  }
}
```

#### POST /api/logout

Requires `Authorization: Bearer {token}` header.

Response:
```json
{
  "message": "Logged out successfully",
  "data": null
}
```

### Users

#### POST /api/users

Request:
```json
{
  "email": "john@example.com",
  "password": "password123",
  "name": "John Doe"
}
```

Response (201):
```json
{
  "message": "User created successfully",
  "data": {
    "id": 1,
    "email": "john@example.com",
    "name": "John Doe",
    "created_at": "2025-01-01T00:00:00+00:00"
  }
}
```

#### GET /api/users

| Param | Type | Description |
|-------|------|-------------|
| `search` | string | Filter by name or email |
| `sortBy` | string | `name`, `email`, or `created_at` (default) |
| `page` | int | Page number |

Response:
```json
{
  "message": "Success",
  "data": [
    {
      "id": 1,
      "email": "john@example.com",
      "name": "John Doe",
      "role": "user",
      "created_at": "2025-01-01T00:00:00+00:00",
      "orders_count": 5,
      "can_edit": true
    }
  ],
  "pagination": {
    "page": 1,
    "per_page": 15,
    "total": 50,
    "last_page": 4
  }
}
```

**Authorization Rules (`can_edit`):**
- Administrator: Can edit any user
- Manager: Can edit users with `user` role only
- User: Can edit themselves only
- Guest: Returns `null`

## Architecture

```
app/
├── Actions/                   # Business logic (single responsibility)
│   ├── Auth/
│   │   ├── LoginAction
│   │   └── LogoutAction
│   └── User/
│       ├── CreateUserAction
│       └── ListUsersAction
├── Enums/
│   └── UserRole               # administrator, manager, user
├── Http/
│   ├── Controllers/Api/       # Thin controllers, delegate to Actions
│   ├── Requests/              # Validation (FormRequest classes)
│   ├── Resources/             # Response transformation (JsonResource)
│   └── Responses/
│       └── ApiResponse        # Standardized API responses
├── Mail/                      # Queued mailables
├── Models/
└── Policies/                  # Authorization logic
```

## Code Conventions

### Naming

| Type | Pattern | Example |
|------|---------|---------|
| Action | `{Verb}{Noun}Action` | `CreateUserAction` |
| Request | `{Verb}{Noun}Request` | `StoreUserRequest` |
| Resource | `{Noun}Resource` | `UserResource` |
| Policy | `{Noun}Policy` | `UserPolicy` |
| Mailable | `{Descriptive}Mail` | `WelcomeUserMail` |

### Patterns

- **Actions**: Single responsibility. Business logic lives here, not in controllers.
- **Form Requests**: All validation in dedicated request classes.
- **API Resources**: Response transformation with conditional fields via `when()`.
- **ApiResponse**: Class-based standardized responses (`ApiResponse::success()`, `ApiResponse::error()`).
- **Policies**: Authorization via `$user->can('edit', $target)`. Auto-discovered by naming convention.
- **Enums**: Type-safe constants for roles.

### Adding New Features

```
1. Create Action      → app/Actions/{Domain}/{Verb}{Noun}Action.php
2. Create Request     → php artisan make:request {Verb}{Noun}Request
3. Create/Update Resource → app/Http/Resources/
4. Add route          → routes/api.php
5. Wire in Controller → Inject Action, return Resource wrapped in ApiResponse::success()
6. Write tests        → tests/Feature/Api/
```

## Testing

```bash
php artisan test                         # Run all tests
php artisan test --filter=UserController # Filter by name
```

### Test Structure

```
tests/
├── Feature/Api/           # Integration tests (HTTP → DB)
│   ├── AuthControllerTest
│   └── UserControllerTest
└── Unit/                  # Isolated unit tests
    ├── Enums/UserRoleTest
    └── Policies/UserPolicyTest
```

## Code Style

```bash
vendor/bin/pint            # Auto-fix formatting
vendor/bin/pint --dirty    # Fix only changed files
```

## Configuration

| Environment Variable | Description | Default |
|---------------------|-------------|---------|
| `MAIL_ADMIN_ADDRESS` | Admin notification recipient | `admin@example.com` |
| `APP_PER_PAGE` | Pagination page size | `15` |
