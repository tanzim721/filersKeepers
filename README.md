# Ticket Sync Application for Filekeeper.....

A Laravel-based enterprise application that synchronizes tickets between a local database and ServiceNow using OAuth2 authentication. Built for the technical assignment requirements with comprehensive testing and clean architecture.

![Laravel](https://img.shields.io/badge/Laravel-12.28.1-red.svg)
![PHP](https://img.shields.io/badge/PHP-8.3+-blue.svg)
![MySQL](https://img.shields.io/badge/MySQL-8.0+-orange.svg)
![License](https://img.shields.io/badge/License-MIT-green.svg)

## Features

- **Google OAuth2 Authentication** - Secure login via Laravel Socialite
- **Local Ticket Management** - Create, edit, and manage tickets with status tracking
- **ServiceNow Integration** - Real-time synchronization with ServiceNow instances
- **Sync Status Dashboard** - Visual indicators for sync status (Synced/Not Synced/Failed)
- **Comprehensive Testing** - Unit and Feature tests with high coverage
- **Responsive UI** - Clean interface built with Tailwind CSS
- **Security Features** - CSRF protection, input validation, and user authorization
- **Batch Operations** - Sync all tickets at once or individually
- **Error Handling** - Graceful failure handling with detailed feedback

## Prerequisites

Before you begin, ensure you have the following installed:

- **PHP 8.1 or higher** with required extensions
- **Composer** (PHP dependency manager)
- **Node.js** (v16 or higher) and **NPM**
- **MySQL** (v8.0 or higher)
- **Git** for version control

## Installation

```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

Create a MySQL database and update your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_filekeeper
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password
```

Run database migrations:

```bash
# Create database tables
php artisan migrate


## OAuth Configuration

### Google OAuth Setup

1. **Create Google Cloud Project**:
   - Visit [Google Cloud Console](https://console.cloud.google.com/)
   - Create a new project or select an existing one
   - Enable the **Google+ API**

2. **Create OAuth Credentials**:
     ```
     http://localhost:8000/auth/google/callback
     ```

3. **Update Environment Variables**:
   ```env
   GOOGLE_CLIENT_ID=your-google-client-id
   GOOGLE_CLIENT_SECRET=your-google-client-secret
   GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
   ```

### ServiceNow Developer Instance Setup

1. **Sign Up for ServiceNow Developer Program**:
   - Visit [ServiceNow Developer Portal](https://developer.servicenow.com/)
   - Create an account and request a **free developer instance**
   - Wait for instance provisioning (usually takes a few minutes)

2. **Get Instance Details**:
   - Note your instance URL (e.g., `https://dev123456.service-now.com`)
   - Use your developer account credentials

3. **Configure Environment Variables**:
   ```env
   SERVICENOW_INSTANCE=https://your-instance.service-now.com
   SERVICENOW_USERNAME=your-servicenow-username
   SERVICENOW_PASSWORD=your-servicenow-password
   ```

```bash
# Compile frontend assets (run in separate terminal)
npm run dev

# Start Laravel development server
php artisan serve
```

Visit `http://localhost:8000` in your browser.

### Production Mode

```bash
# Build assets for production
npm run build


## Usage Guide

### 1. User Authentication

1. **Visit Homepage**: Go to `http://localhost:8000`
2. **Sign In**: Click "Sign In" button
3. **Google OAuth**: Click "Sign in with Google" and authorize the application
4. **Dashboard Access**: You'll be redirected to the dashboard upon successful authentication

### Key Components

#### 1. Authentication System
- **SocialAuthController**: Handles Google OAuth2 flow
- **Laravel Socialite**: Manages OAuth provider integration
- **User Model**: Stores user data with provider information

#### 2. Ticket Management
- **Ticket Model**: Core data model with relationships
- **TicketController**: CRUD operations for tickets
- **TicketPolicy**: Authorization rules for ticket access

#### 3. ServiceNow Integration
- **ServiceNowService**: API communication layer
- **Guzzle HTTP Client**: HTTP requests to ServiceNow REST API
- **Error Handling**: Comprehensive exception management


### ServiceNow Mapping

The application maps local ticket statuses to ServiceNow incident states:

| Local Status | ServiceNow State | Code |
|-------------|------------------|------|
| Open        | New             | 1    |
| In Progress | In Progress     | 2    |
| Resolved    | Resolved        | 6    |
| Closed      | Closed          | 7    |

## Configuration

### Environment Variables

Complete list of required environment variables:

```env
# Application
APP_NAME="Ticket Sync App"
APP_ENV=local
APP_KEY=base64:generated-app-key
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ticket_sync_db
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Google OAuth
GOOGLE_CLIENT_ID=your-google-client-id
GOOGLE_CLIENT_SECRET=your-google-client-secret
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback

# ServiceNow
SERVICENOW_INSTANCE=https://your-instance.service-now.com
SERVICENOW_USERNAME=your-servicenow-username
SERVICENOW_PASSWORD=your-servicenow-password

# Mail (Optional)
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

# Logging
LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug
```

### Artisan Commands

Custom commands available:

```bash
# Test ServiceNow connection
php artisan servicenow:test

# Clear all caches
php artisan optimize:clear

