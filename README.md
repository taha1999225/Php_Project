# Smart Appointment Booking System

A complete PHP web application demonstrating fundamental PHP concepts, OOP, authentication, APIs, and file management with admin back office.

## Features

- ✅ User registration and login with password hashing
- ✅ Session-based authentication with role-based access control
- ✅ OAuth 2.0 implementation (mock demonstration)
- ✅ JWT token generation and validation for API authentication
- ✅ Appointment booking system with status tracking
- ✅ Admin back office for managing appointments and users
- ✅ Approve/Reject appointment functionality
- ✅ File upload with validation (PDF, JPG, PNG)
- ✅ RESTful API endpoints with JWT Bearer token authentication
- ✅ Object-Oriented Programming (OOP) with encapsulation
- ✅ Clean and responsive UI

## PHP Concepts Demonstrated

### 1. **Variables**
Used throughout for storing user data, form inputs, and database connections.

### 2. **Conditionals**
- `if/else`: Form validation, login checks
- `if/elseif/else`: Input validation with multiple conditions
- `switch`: Appointment status handling, API method routing

### 3. **Arrays**
- Associative arrays for user data, appointments
- `$_POST`, `$_GET`, `$_FILES` superglobals

### 4. **Loops**
- `foreach`: Displaying appointments, files, error messages
- `while`: Database result iteration
- `for`: Available in statistics calculations

### 5. **Functions**
All utility functions in `includes/library.php`:
- `sanitize_input()`
- `validate_email()`
- `generate_jwt()`
- `verify_jwt()`
- `redirect()`
- `format_date()`
- `is_logged_in()`

### 6. **$_GET and $_POST**
- `$_POST`: Form submissions (login, register, appointments)
- `$_GET`: Navigation and query parameters
- `$_FILES`: File uploads

## Object-Oriented Programming

### Classes with Encapsulation

1. **Database** (`classes/Database.php`)
   - Private properties: `$host`, `$user`, `$password`, `$connection`
   - Public methods: `getConnection()`, `executeQuery()`
   - Demonstrates encapsulation and prepared statements

2. **User** (`classes/User.php`)
   - Private properties: `$id`, `$name`, `$email`, `$role`
   - Getters and setters for all properties
   - Methods: `register()`, `login()`, `getUserById()`, `getAllUsers()`

3. **Appointment** (`classes/Appointment.php`)
   - Methods: `create()`, `updateStatus()`, `getByUserId()`, `getAllAppointments()`
   - Demonstrates business logic encapsulation

4. **FileUploader** (`classes/FileUploader.php`)
   - File validation: size, type, MIME type
   - Methods: `validateFile()`, `upload()`, `getFilesByUserId()`

## File Structure

\`\`\`
appointment-system/
├── admin/                    # Admin back office
│   ├── index.php            # Admin dashboard
│   ├── appointments.php     # Manage appointments (approve/reject)
│   └── users.php            # View all users
├── api/
│   ├── auth_api.php          # JWT authentication API (with OAuth)
│   └── appointment_api.php   # Appointment CRUD API (with admin endpoints)
├── assets/
│   └── style.css             # CSS styling
├── classes/
│   ├── Database.php          # Database connection class
│   ├── User.php              # User management class
│   ├── Appointment.php       # Appointment class
│   └── FileUploader.php      # File upload handler
├── config/
│   └── database.php          # Configuration settings
├── database/
│   └── schema.sql            # Database schema
├── includes/
│   └── library.php           # Utility functions
├── uploads/                  # File upload directory
├── index.php                 # Homepage
├── login.php                 # Login page
├── register.php              # Registration page
├── dashboard.php             # User dashboard
├── appointment.php           # Book appointment
├── upload.php                # File upload
├── logout.php                # Logout handler
├── oauth-callback.php        # OAuth callback handler
├── api-test.html            # API testing interface
└── README.md                 # This file
\`\`\`

## Installation

### Requirements
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- XAMPP, WAMP, or LAMP (recommended for beginners)

### Setup Instructions

1. **Clone or download the project**
   \`\`\`bash
   git clone <repository-url>
   cd appointment-system
   \`\`\`

2. **Create the database**
   - Open phpMyAdmin or MySQL command line
   - Create a new database named `appointment_system`
   - Import the schema:
     \`\`\`sql
     mysql -u root -p appointment_system < database/schema.sql
     \`\`\`

3. **Configure database connection**
   - Edit `config/database.php`
   - Update database credentials if needed:
     \`\`\`php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     define('DB_NAME', 'appointment_system');
     \`\`\`

4. **Create an admin user**
   - After importing schema, run this SQL command:
     \`\`\`sql
     INSERT INTO users (name, email, password, role) 
     VALUES ('Admin User', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
     \`\`\`
   - Login credentials: `admin@example.com` / `password`

5. **Set up file permissions**
   \`\`\`bash
   chmod 777 uploads/
   \`\`\`

6. **Start your web server**
   - For XAMPP: Place project in `htdocs/` folder
   - Access via: `http://localhost/appointment-system/`

## Usage

### 1. Register a New Account
- Go to `register.php`
- Fill in name, email, and password
- Passwords are hashed using `password_hash()`

### 2. Login
- Use registered credentials
- Session is created upon successful login
- Try OAuth mock login (creates a test user)

### 3. Book Appointments
- Navigate to "Book Appointment"
- Select date and provide reason
- Appointment status starts as "pending"

### 4. Upload Documents
- Go to "Upload Document"
- Select PDF, JPG, or PNG file (max 5MB)
- File validation checks type, size, and MIME type

### 5. View Dashboard
- See all your appointments with status badges
- View statistics (total, pending, approved, rejected)
- See uploaded files

### 6. Admin Dashboard (Admin Users Only)
- Login with admin credentials
- Navigate to Admin Dashboard from the menu
- Approve or reject pending appointments
- View all users in the system
- See system-wide statistics
- Filter appointments by status

## API Endpoints

### Authentication API
**POST** `/api/auth_api.php`

**Regular Login:**
\`\`\`json
{
  "email": "user@example.com",
  "password": "password123"
}
\`\`\`

**OAuth 2.0 Login:**
\`\`\`json
{
  "oauth_provider": "google",
  "email": "user@gmail.com",
  "name": "John Doe",
  "oauth_id": "google_12345",
  "oauth_token": "ya29.a0AfH6SMB..."
}
\`\`\`

Response:
\`\`\`json
{
  "success": true,
  "message": "Login successful",
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "user@example.com",
    "role": "user"
  }
}
\`\`\`

### Appointment API

**GET** `/api/appointment_api.php`
- Headers: `Authorization: Bearer <token>`
- Returns user appointments (or all appointments if admin)

**POST** `/api/appointment_api.php`
- Headers: `Authorization: Bearer <token>`
- Body:
\`\`\`json
{
  "appointment_date": "2024-12-20",
  "reason": "Medical checkup"
}
\`\`\`

**PUT** `/api/appointment_api.php` *(Admin Only)*
- Headers: `Authorization: Bearer <token>`
- Body:
\`\`\`json
{
  "appointment_id": 5,
  "status": "approved"
}
\`\`\`
- Status values: `pending`, `approved`, `rejected`

## Testing the APIs

### Using the Built-in API Tester
1. Open `api-test.html` in your browser
2. Login to get JWT token
3. Test all API endpoints interactively
4. See real-time JSON responses

### Using Postman/cURL
\`\`\`bash
# Login
curl -X POST http://localhost/appointment-system/api/auth_api.php \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","password":"password"}'

# Get appointments (use token from login)
curl -X GET http://localhost/appointment-system/api/appointment_api.php \
  -H "Authorization: Bearer YOUR_JWT_TOKEN"

# Create appointment
curl -X POST http://localhost/appointment-system/api/appointment_api.php \
  -H "Authorization: Bearer YOUR_JWT_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"appointment_date":"2024-12-25","reason":"Consultation"}'

# Update appointment status (admin only)
curl -X PUT http://localhost/appointment-system/api/appointment_api.php \
  -H "Authorization: Bearer YOUR_ADMIN_JWT_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{"appointment_id":1,"status":"approved"}'
\`\`\`

## Security Features

1. **Password Hashing**: Uses `password_hash()` with bcrypt
2. **Prepared Statements**: Prevents SQL injection
3. **Input Sanitization**: All inputs sanitized with `htmlspecialchars()`
4. **Session Security**: Secure session management
5. **JWT Tokens**: For API authentication
6. **File Validation**: Multiple layers (size, type, MIME)
7. **Role-Based Access Control**: Admin and user roles
8. **API Authorization**: JWT Bearer token validation

## Testing the Application

### Test Credentials
**Admin Account:**
- Email: `admin@example.com`
- Password: `password`

**Regular Users:**
- Register new account via registration page
- Or use OAuth mock login

### Test Scenarios
1. ✅ Register → Login → Book Appointment
2. ✅ Upload different file types (valid/invalid)
3. ✅ Try uploading file > 5MB (should fail)
4. ✅ Login as admin → Approve/Reject appointments
5. ✅ Test role-based access control
6. ✅ Test API with api-test.html or Postman
7. ✅ Test OAuth 2.0 login flow
8. ✅ Verify JWT token expiration

## Learning Points

This project demonstrates:
- ✅ **Variables** in all files
- ✅ **if/else, switch** statements
- ✅ **Arrays** for data storage
- ✅ **Loops** (for, while, foreach)
- ✅ **Functions** in library.php
- ✅ **$_GET, $_POST** for form handling
- ✅ **Password hashing** for security
- ✅ **Sessions** for authentication
- ✅ **Prepared statements** to prevent SQL injection
- ✅ **OOP** with classes, encapsulation, getters/setters
- ✅ **File uploads** with complete validation
- ✅ **JWT** token generation/validation
- ✅ **OAuth 2.0** implementation pattern
- ✅ **RESTful APIs** with proper HTTP methods
- ✅ **Role-based access control**
- ✅ **Admin back office** functionality

## Common Issues

### Database Connection Error
- Check `config/database.php` credentials
- Ensure MySQL service is running
- Verify database exists

### File Upload Fails
- Check `uploads/` directory permissions (777)
- Verify PHP `upload_max_filesize` and `post_max_size` in php.ini

### Session Issues
- Ensure `session_start()` is at top of pages
- Check browser cookies are enabled

### Cannot Access Admin Dashboard
- Ensure you're logged in with an admin account
- Check that user role is set to 'admin' in database
- Use the provided admin credentials

### API Returns 401 Unauthorized
- Check JWT token is valid and not expired
- Ensure Authorization header format: `Bearer <token>`
- Token expires after 24 hours - login again

## Architecture Overview

### Authentication Flow
1. User submits credentials to `login.php`
2. System validates against database
3. Session created with user_id and role
4. User redirected to appropriate dashboard (admin/user)

### API Authentication Flow
1. Client sends credentials to `/api/auth_api.php`
2. Server validates and generates JWT token
3. Client stores token
4. Client includes token in Authorization header for API requests
5. Server validates JWT before processing requests

### OAuth 2.0 Flow (Mock Implementation)
1. User clicks "Login with Google"
2. Redirects to `oauth-callback.php`
3. Mock OAuth data is processed
4. User created or logged in via `loginWithOAuth()`
5. Session established and user redirected

### Admin Approval Flow
1. User books appointment (status: pending)
2. Admin views in admin dashboard
3. Admin clicks Approve or Reject
4. Status updated via `updateStatus()` method
5. User sees updated status in their dashboard

## Future Enhancements

- Email notifications on appointment approval/rejection
- Real Google/Facebook OAuth 2.0 integration
- Appointment calendar view
- File preview/download functionality
- User profile management
- Appointment cancellation by users
- Dashboard analytics and charts

## Credits

Created for university coursework demonstrating PHP fundamentals.

## License

Free to use for educational purposes.
