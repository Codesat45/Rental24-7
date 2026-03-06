# Car Rental Agency System

A complete car rental management system with separate interfaces for customers and rental agencies.

## Features

### For Customers
- Register and login
- Browse available cars
- View car details (model, number, seating capacity, rent per day)
- Book cars with start date and duration
- Responsive design

### For Car Rental Agencies
- Register and login
- Add new cars to inventory
- Edit existing car details
- View all bookings with customer information
- Manage car availability

## Technologies Used

- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5
- **Backend**: Core PHP
- **Database**: MySQL

## Installation Instructions

1. **Setup Database**
   - Import the SQL file: `database/car_rental.sql`
   - This will create the database and tables
   - Default credentials are included for testing

2. **Configure Database Connection**
   - Edit `backend/config.php` if needed
   - Default settings:
     - Host: localhost
     - User: root
     - Password: (empty)
     - Database: car_rental

3. **Run the Application**
   - Place the project in your web server directory (htdocs for XAMPP, www for WAMP)
   - Access via: `http://localhost/car-rental/frontend/`

## Default Test Accounts

**Customer Account:**
- Email: customer@test.com
- Password: password123

**Agency Account:**
- Email: agency@test.com
- Password: password123

## Project Structure

```
car-rental/
├── backend/
│   ├── config.php          # Database configuration
│   ├── auth.php            # Authentication functions
│   ├── cars.php            # Car management functions
│   └── index.php
├── frontend/
│   ├── css/
│   │   └── style.css       # Custom styles
│   ├── includes/
│   │   └── navbar.php      # Navigation bar
│   ├── index.php           # Home page
│   ├── login.php           # Login page
│   ├── register-customer.php
│   ├── register-agency.php
│   ├── available-cars.php  # Browse cars
│   ├── manage-cars.php     # Agency: Add/Edit cars
│   ├── view-bookings.php   # Agency: View bookings
│   └── logout.php
└── database/
    └── car_rental.sql      # Database schema
```

## Database Schema

### Tables

1. **users** - Stores customer and agency accounts
2. **cars** - Stores vehicle information
3. **bookings** - Stores rental bookings

## Key Features Implementation

- **Access Control**: Agency-only pages are protected with session checks
- **Responsive Design**: Bootstrap 5 for mobile-friendly interface
- **Security**: Password hashing with PHP's password_hash()
- **Modular Code**: Separated concerns (auth, cars, config)
- **Clean UI**: Simple and intuitive design
- **Data Validation**: Form validation on both client and server side

## Usage Flow

1. **Customer Journey**:
   - Register → Login → Browse Cars → Select Car → Choose dates → Book

2. **Agency Journey**:
   - Register → Login → Add Cars → View Bookings

## Notes

- Cars become unavailable after booking
- Only logged-in customers can book cars
- Agencies cannot book cars
- Non-logged-in users can browse but must login to book
