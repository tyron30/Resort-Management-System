# Resort Management System

A comprehensive web-based resort management system built with PHP, MySQL, and modern frontend technologies.

## Features

### Authentication
- Admin login with session management
- Secure password hashing
- Role-based access control

### Dashboard
- KPI cards (Total Guests, Available Rooms, Bookings Today, Total Revenue)
- Interactive charts (Monthly Bookings, Revenue Trends, Room Status)
- Recent bookings overview

### Room Management
- Add, edit, delete rooms
- Room types: Standard, Deluxe, Family, Suite
- Status tracking: Available, Occupied, Maintenance
- Price management

### Guest Management
- Guest registration and management
- Contact information storage
- Booking history

### Booking Management
- Create and manage bookings
- Automatic room availability checking
- Booking status tracking (Pending, Confirmed, Checked-in, Checked-out)

### Payment Management
- Record payments with multiple methods
- Invoice number generation
- Payment history tracking

### Staff Management
- Add and manage staff members
- Role assignment (Receptionist, Housekeeping, Manager)
- Shift schedule management

### Reports
- Daily and monthly booking reports
- Revenue analysis
- Occupancy rate calculations
- PDF export functionality

## Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, Tailwind CSS, JavaScript
- **Charts**: Chart.js
- **Icons**: FontAwesome
- **Server**: XAMPP (Apache, MySQL, PHP)

## Installation

### Prerequisites
- XAMPP installed and running
- PHP 7.4 or higher
- MySQL 5.7 or higher

### Setup Steps

1. **Clone or Download the Project**
   ```
   Place the project files in your XAMPP htdocs directory:
   C:\xampp\htdocs\resort-management-system
   ```

2. **Database Setup**
   - Start XAMPP Control Panel
   - Start Apache and MySQL services
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `resort_management`
   - Import the `database.sql` file from the project root

3. **Configuration**
   - The database configuration is already set in `includes/config.php`
   - Default database settings:
     - Host: localhost
     - Database: resort_management
     - Username: root
     - Password: (empty)

4. **Access the Application**
   - Open your browser and go to: `http://localhost/resort-management-system`
   - Login with default credentials:
     - Username: admin
     - Password: password

## Project Structure

```
resort-management-system/
├── includes/                 # PHP classes and configuration
│   ├── config.php           # Database configuration
│   ├── Database.php         # Database connection class
│   ├── Room.php            # Room management class
│   ├── Booking.php         # Booking management class
│   ├── Payment.php         # Payment management class
│   ├── Staff.php           # Staff management class
│   └── User.php            # User authentication class
├── api/                     # API endpoints
│   └── get_room.php        # Get room data API
├── assets/                  # Static assets
│   ├── css/                # Custom CSS files
│   ├── js/                 # JavaScript files
│   └── images/             # Image assets
├── pages/                   # Additional pages
├── database.sql             # Database schema and sample data
├── dashboard.php            # Main dashboard
├── rooms.php               # Room management page
├── login.php               # Login page
├── README.md               # This file
└── TODO.md                 # Development tasks
```

## Default Login Credentials

- **Username**: admin
- **Password**: password

## Database Schema

### Tables
- `users` - Admin users
- `rooms` - Room information
- `guests` - Guest details
- `bookings` - Booking records
- `payments` - Payment transactions
- `staff` - Staff members

### Sample Data
The database includes sample data for testing:
- 10 rooms (various types and statuses)
- 10 guests
- 10 bookings
- 5 staff members
- 10 payment records

## Features in Development

- [ ] Guest management page
- [ ] Booking management page
- [ ] Payment management page
- [ ] Staff management page
- [ ] Reports page
- [ ] QR Code booking lookup
- [ ] Calendar booking view
- [ ] Room availability calendar
- [ ] Printable receipts
- [ ] Dark/Light mode toggle

## Security Features

- Password hashing with bcrypt
- Session-based authentication
- Input sanitization
- SQL injection prevention with prepared statements
- XSS protection

## Browser Support

- Chrome 80+
- Firefox 75+
- Safari 13+
- Edge 80+

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This project is for educational and demonstration purposes.

## Support

For issues or questions, please check the code comments or create an issue in the repository.
