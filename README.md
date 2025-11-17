BankFlow - Banking Account Management System

 Overview of the system

BankFlow is a modern, web-based banking portal designed for efficient management of customer bank accounts. it allows Sales Officers to create new accounts and Managers to verify and approve them. With a sleek, responsive interface and robust backend, BankFlow streamlines the account opening and management process for financial institutions.

 Key Features
- User Authentication & Role Management - Secure login system with Sales and Manager roles
- Account Management - Create, view, and manage customer bank accounts
- Status Workflow - Account status tracking (Pending → Verified → Approved/Rejected)
- EMI Calculator - Built-in loan EMI calculation tool
- Audit Logging - Comprehensive activity tracking
- Responsive Design - Works seamlessly on desktop and mobile devices

 Technology Stack

 Frontend
- HTML5 - Semantic markup structure
- CSS3 - Modern styling with CSS Grid, Flexbox, and custom properties
- Vanilla JavaScript - Client-side functionality and API interactions
- Font Awesome - Icon library for UI elements

 Backend
- PHP - Server-side logic and API endpoints
- MySQL - Relational database for data storage
- PDO - Secure database interactions

 Security
- Password Hashing - bcrypt password encryption
- Session Management - Secure user session handling
- Input Validation - Client and server-side validation

 Project Structure

```
bankflow-system/
├── index.html          # Login and registration page
├── main.html           # Main application dashboard
├── api.php             # Main API endpoint for account operations
├── login.php           # User authentication handler
├── register.php        # User registration handler
├── auth_check.php      # Session validation
├── config.php          # Database configuration
├── bankflow_db.sql     # Database schema
├── bank_system.sql     # Database schema
└── README.md           # This file
```

 Setup Instructions

 Prerequisites
- Web server with PHP support (XAMPP, WAMP, LAMP, or similar)
- MySQL database server
- Modern web browser

 Installation Steps

1. Database Setup
   ```sql
   -- Create database and import schema
   mysql -u root -p < database.sql
   ```

2. Configuration
   - Update database credentials in `config.php`:
   ```php
   $host = 'localhost';
   $dbname = 'bank_system';
   $username = 'root';
   $password = '';
   ```

3. File Deployment
   - Place all project files in your web server's document root
   - Ensure PHP has read/write permissions

4. Access Application
   - Open `http://localhost/index.html` in your browser
   - Register a new user or use existing credentials

 Default User Roles
- Sales Officer: Can create new accounts and view existing ones
- Manager: Can verify, approve, and manage all accounts

 API Endpoints

 Account Management
- `POST api.php?action=save_account` - Create new account
- `GET api.php?action=get_accounts` - Retrieve all accounts
- `POST api.php?action=update_account_status` - Update account status

 Authentication
- `POST login.php` - User login
- `POST register.php` - User registration

 Database Schema

 Accounts Table
```sql
CREATE TABLE accounts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL,
  phone VARCHAR(20),
  dob DATE,
  id_type VARCHAR(50),
  id_number VARCHAR(100),
  address TEXT,
  account_type VARCHAR(50) NOT NULL,
  balance DECIMAL(10,2) DEFAULT 0,
  status VARCHAR(50) DEFAULT 'pending',
  account_number VARCHAR(50),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

 Users Table
```sql
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  name VARCHAR(100) NOT NULL,
  role ENUM('sales', 'manager') DEFAULT 'sales',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

 Usage Guide

 For Sales Officers
1. Log in with Sales Officer credentials
2. Navigate to "Open Account" to create new customer accounts
3. Fill in customer details and submit
4. View created accounts in "View Accounts" section

 For Managers
1. Log in with Manager credentials
2. Review pending accounts in "View Accounts"
3. Verify customer information
4. Approve or reject accounts as appropriate
5. Monitor system activity in "Audit Logs"

 EMI Calculator
1. Navigate to "EMI Calculator"
2. Enter loan amount, interest rate, and tenure
3. View calculated monthly EMI and total payment details

 Assumptions & Limitations

 Assumptions
- Local development environment with PHP and MySQL
- Single-branch banking operations
- Basic account types (Savings, Current, Business, Student)
- Kenyan Shilling (KES) as default currency

 Limitations
- No password recovery mechanism
- Audit logs stored in localStorage (browser-specific)
- No transaction processing capabilities
- No email notifications
- Basic input validation without advanced sanitization
- No multi-currency support

 Security Considerations

- Passwords are hashed using bcrypt
- Session-based authentication
- SQL injection prevention using PDO prepared statements
- Client and server-side input validation
- Role-based access control

 Browser Compatibility

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+

 Future Enhancements

- Transaction processing system
- Email notifications
- Password recovery
- Multi-currency support
- Advanced reporting
- Mobile application
- API rate limiting
- Enhanced security measures

 Troubleshooting

 Common Issues

1. Database Connection Error
   - Verify database credentials in `config.php`
   - Ensure MySQL service is running

2. Login Issues
   - Check if users table exists and has data
   - Verify password hashing in register.php

3. API Errors
   - Check PHP error logs for detailed messages
   - Verify all required fields in API requests

 Logs
- Check web server error logs for PHP issues
- Browser console for client-side errors

 Support

For technical support or questions about this system, please refer to the source code documentation or contact the development team.


BankFlow - Streamlining Banking Operations Since 2025
