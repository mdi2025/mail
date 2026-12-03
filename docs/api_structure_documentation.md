# REST API Architecture & Job Application Guide

This document outlines the standard REST API structure implemented in this project to make it production-ready and ideal for showing to employers abroad.

## 🚀 Key Architectural Patterns Implemented

We have introduced a decoupled REST API directory structure in line with modern Laravel best practices:

1. **Authentication via Laravel Sanctum**: Token-based authentication using personal access tokens.
2. **Dedicated API Controllers**: Placed in `app/Http/Controllers/Api` to isolate them from web controllers.
3. **API Resources (JsonResource)**: Formatting layer in `app/Http/Resources` to decouple database columns from the JSON output.
4. **Form Requests**: Custom requests under `app/Http/Requests/Api` inheriting from a customized `BaseApiRequest` to ensure validation errors are returned as JSON.
5. **Authorization Policies**: Policies in `app/Policies` protecting routes based on ownership.
6. **API Response Trait**: Standardized JSON formats across all endpoints.
7. **Postman Collection**: A complete importable JSON file in the root to test the API immediately.

---

## 📁 API Directory Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   └── Api/
│   │       ├── AuthController.php          # Register, Login, Logout, Profile
│   │       ├── EmailTemplateController.php # CRUD for Templates
│   │       ├── MailController.php          # Inbox, Sent, Drafts, Starred, Trash, Restore
│   │       └── UserController.php          # CRUD for Employee Directory
│   ├── Requests/
│   │   └── Api/
│   │       ├── BaseApiRequest.php          # Formats validation errors to JSON
│   │       ├── RegisterRequest.php
│   │       ├── LoginRequest.php
│   │       ├── UserStoreRequest.php
│   │       ├── UserUpdateRequest.php
│   │       ├── EmailTemplateStoreRequest.php
│   │       ├── EmailTemplateUpdateRequest.php
│   │       └── MailStoreRequest.php
│   ├── Resources/
│   │   ├── UserResource.php
│   │   ├── EmailTemplateResource.php
│   │   └── MailResource.php
│   └── Traits/
│       └── ApiResponseTrait.php            # Consistent response structure
├── Policies/
│   ├── EmailTemplatePolicy.php             # Authorizes template updates/deletions
│   └── MailPolicy.php                      # Authorizes mail viewing/deletions
routes/
└── api.php                                 # 25 Route Endpoints with 'api.' namespace
postman_collection.json                      # Ready-to-import Postman Collection
```

---

## 🔐 Endpoints & Routing Table

All route names are prefixed with `api.` to prevent name collisions:

### 1. Authentication (Public & Private)
* `POST /api/auth/register` &rarr; `api.auth.register` (Public)
* `POST /api/auth/login` &rarr; `api.auth.login` (Public)
* `GET /api/auth/profile` &rarr; `api.auth.profile` (Sanctum Auth)
* `POST /api/auth/logout` &rarr; `api.auth.logout` (Sanctum Auth)

### 2. User Accounts Management (Sanctum Auth)
* `GET /api/users` &rarr; `api.users.index`
* `POST /api/users` &rarr; `api.users.store`
* `GET /api/users/{user}` &rarr; `api.users.show`
* `PUT/PATCH /api/users/{user}` &rarr; `api.users.update`
* `DELETE /api/users/{user}` &rarr; `api.users.destroy`

### 3. Email Templates (Sanctum Auth)
* `GET /api/templates` &rarr; `api.templates.index`
* `POST /api/templates` &rarr; `api.templates.store`
* `GET /api/templates/{template}` &rarr; `api.templates.show`
* `PUT/PATCH /api/templates/{template}` &rarr; `api.templates.update`
* `DELETE /api/templates/{template}` &rarr; `api.templates.destroy`

### 4. Mails & Messaging (Sanctum Auth)
* `GET /api/mails/inbox` &rarr; `api.mails.inbox`
* `GET /api/mails/sent` &rarr; `api.mails.sent`
* `GET /api/mails/drafts` &rarr; `api.mails.drafts`
* `GET /api/mails/starred` &rarr; `api.mails.starred`
* `GET /api/mails/trash` &rarr; `api.mails.trash`
* `POST /api/mails` &rarr; `api.mails.store`
* `GET /api/mails/{mail}` &rarr; `api.mails.show`
* `POST /api/mails/{mail}/toggle-starred` &rarr; `api.mails.toggle-starred`
* `POST /api/mails/{mail}/toggle-read` &rarr; `api.mails.toggle-read`
* `POST /api/mails/{id}/restore` &rarr; `api.mails.restore`
* `DELETE /api/mails/{id}` &rarr; `api.mails.destroy`

---

## 💼 How to Use This in International Job Applications

When presenting this project to recruiters or technical interviewers abroad:

1. **Highlight the Clean Separation**: Explain how you separated the Blade-based web views from the API resources, ensuring that the backend can serve both a web app and a mobile or single-page app (SPA) frontend.
2. **Stress on Security**: Show how you used **Laravel Sanctum** for secure, token-based API authentication and implemented **Model Policies** (`MailPolicy`, `EmailTemplatePolicy`) to guarantee users can only access their own data.
3. **Data Formatting (API Resources)**: Mention that you implemented **JsonResource** to map database columns to external API responses. This shields frontend code from database schema changes.
4. **Consistent API Response standard**: Emphasize how you used a custom trait (`ApiResponseTrait`) and a base Request class (`BaseApiRequest`) to enforce a single error and success format.
5. **Pre-configured Postman Collection**: Show technical assessors that you provide a complete `postman_collection.json` in your repository. They can import it, register a user, log in, and auto-populate the token environment variable instantly to test the code.
