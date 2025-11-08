# COVID-19 Test Management System

A comprehensive web-based system for managing COVID-19 test requests, results, and hospital assignments built with PHP and MySQL.

## Features

### User Features
- **User Registration & Login**: Secure user authentication system
- **Profile Management**: Users can update their personal information
- **Test Booking**: Request COVID-19 tests with preferred date and time
- **Test Tracking**: Track test status and view results
- **Test Search**: Public search functionality using Test ID

### Admin Features
- **Admin Dashboard**: Overview of all test requests and statistics
- **Request Management**: Approve, assign hospitals, and update test status
- **Hospital Management**: Manage hospital information and assignments
- **Result Management**: Add and manage test results
- **Comprehensive Reporting**: View all tests, users, and system statistics

### System Features
- **Hospital Integration**: Pre-defined hospitals with assignment capability
- **Status Tracking**: Complete test lifecycle management
- **Responsive Design**: Mobile-friendly interface
- **Secure Authentication**: Password hashing and session management
- **Modern UI**: Clean, professional design matching medical standards

## Installation

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)
- Modern web browser

### Setup Instructions

1. **Clone/Download the project files**
   ```
   Download all files to your web server directory
   ```

2. **Database Setup**
   - Create a MySQL database named `covid_test_management`
   - Import the SQL file: `config/setup.sql`
   - Update database credentials in `config/database.php` if needed

3. **Configure Database Connection**
   ```php
   // config/database.php
   private $host = 'localhost';
   private $db_name = 'covid_test_management';
   private $username = 'root';  // Update as needed
   private $password = '';      // Update as needed
   ```

4. **Set Permissions**
   - Ensure web server has read/write access to the project directory
   - Create uploads directory for reports: `mkdir uploads/reports`

5. **Access the System**
   - Open your web browser
   - Navigate to your project URL (e.g., `http://localhost/covid-test-system`)

## Default Admin Credentials

- **Username**: admin@covidtest.com
- **Password**: password

*Please change the default admin password after first login*

## Project Structure

```
covid-test-system/
├── index.php                 # Homepage
├── config/
│   ├── database.php          # Database connection
│   └── setup.sql            # Database schema
├── auth/
│   ├── login.php            # User/Admin login
│   ├── register.php         # User registration
│   └── logout.php           # Logout functionality
├── user/
│   ├── dashboard.php        # User dashboard
│   ├── profile.php          # Profile management
│   ├── book-test.php        # Test booking
│   └── test-details.php     # Test details view
├── admin/
│   ├── dashboard.php        # Admin dashboard
│   ├── manage-request.php   # Request management
│   ├── test-requests.php    # All requests view
│   ├── hospitals.php        # Hospital management
│   └── add-result.php       # Add test results
├── test/
│   └── search.php           # Public test search
├── assets/
│   ├── css/
│   │   └── style.css        # Main stylesheet
│   └── js/
│       └── script.js        # JavaScript functionality
└── uploads/
    └── reports/             # Test report files
```

## Database Schema

### Tables
- **users**: User account information
- **admins**: Administrator accounts
- **hospitals**: Hospital information and locations
- **test_requests**: COVID-19 test requests
- **test_results**: Test results and reports

## Usage Guide

### For Users
1. **Register**: Create an account with personal details
2. **Login**: Access your dashboard
3. **Book Test**: Request a COVID-19 test
4. **Track Progress**: Monitor test status
5. **View Results**: Access test results when available

### For Admins
1. **Login**: Use admin credentials
2. **Review Requests**: Check pending test requests
3. **Assign Hospitals**: Assign tests to appropriate hospitals
4. **Update Status**: Track test progress through stages
5. **Add Results**: Input test results and reports

### Public Features
- **Test Search**: Anyone can search for test results using Test ID
- **Information Pages**: Access general COVID-19 testing information

## Security Features

- Password hashing using PHP's `password_hash()`
- SQL injection prevention with prepared statements
- Session-based authentication
- Input validation and sanitization
- Role-based access control (User/Admin)

## Customization

### Adding New Hospitals
```sql
INSERT INTO hospitals (name, address, phone, email, city, state, pincode) 
VALUES ('Hospital Name', 'Address', 'Phone', 'Email', 'City', 'State', 'Pincode');
```

### Modifying Test Types
Update the test type options in:
- `user/book-test.php`
- Database enum values in `test_requests` table

### Styling Changes
- Main styles: `assets/css/style.css`
- Color scheme based on medical/healthcare theme
- Responsive design for mobile devices

## Browser Support

- Chrome 60+
- Firefox 55+
- Safari 12+
- Edge 79+

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This project is open source and available under the MIT License.

## Support

For support and questions:
- Check the documentation
- Review the code comments
- Test with sample data

## Version History

- **v1.0.0**: Initial release with core functionality
  - User registration and authentication
  - Test booking and management
  - Admin dashboard and controls
  - Hospital assignment system
  - Public test search feature