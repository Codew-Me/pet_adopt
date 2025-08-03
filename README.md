# Pet Adoption App

A comprehensive web application for pet adoption built with HTML, CSS, JavaScript, PHP, and MySQL. This application allows users to browse available pets, submit adoption requests, and provides an admin panel for managing pets and adoption requests.

## Features

### User Features
- **Browse Pets**: View available pets with filtering options (species, size, age)
- **Pet Details**: Detailed information about each pet including photos, medical info, and descriptions
- **User Registration & Login**: Secure user authentication system
- **Adoption Requests**: Submit adoption requests with personal messages
- **User Dashboard**: Track adoption requests and manage profile
- **Responsive Design**: Works on desktop, tablet, and mobile devices

### Admin Features
- **Admin Dashboard**: Overview of statistics and recent activity
- **Pet Management**: Add, edit, and manage pet listings
- **Adoption Management**: Approve or reject adoption requests
- **User Management**: View and manage user accounts
- **Reports**: Track adoption statistics and trends

## Technology Stack

- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Icons**: Font Awesome 6.0
- **Images**: Unsplash API for sample pet photos

## Installation Instructions

### Prerequisites
- XAMPP (or similar PHP/MySQL environment)
- Modern web browser
- Text editor (VS Code recommended)

### Step 1: Setup XAMPP
1. Download and install XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. Start Apache and MySQL services from XAMPP Control Panel

### Step 2: Setup Database
1. Open phpMyAdmin in your browser: `http://localhost/phpmyadmin`
2. Click "Import" tab
3. Choose the file: `database/pet_adoption.sql`
4. Click "Go" to import the database structure and sample data

### Step 3: Configure Application
1. Copy all files to your XAMPP htdocs directory: `c:\xampp\htdocs\pet\`
2. Update database configuration in `config/database.php` if needed:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', ''); // Default XAMPP password is empty
   define('DB_NAME', 'pet_adoption');
   ```

### Step 4: Access the Application
1. Open your web browser
2. Navigate to: `http://localhost/pet/`
3. The application should load with sample data

## Default Login Credentials

### Admin Account
- **Username**: `admin`
- **Password**: `admin123`
- **Access**: Full admin panel access

### Demo User Account
You can create a new user account through the registration page, or use the sample data if available.

## Project Structure

```
pet/
├── admin/                  # Admin panel pages
│   ├── dashboard.php      # Admin dashboard
│   └── ...
├── api/                   # API endpoints
│   ├── submit-adoption.php # Handle adoption requests
│   ├── manage-adoption.php # Admin adoption management
│   └── ...
├── assets/                # Static assets
│   ├── css/
│   │   └── style.css      # Main stylesheet
│   └── js/
│       └── main.js        # Main JavaScript file
├── config/                # Configuration files
│   └── database.php       # Database configuration
├── database/              # Database files
│   └── pet_adoption.sql   # Database structure and sample data
├── includes/              # Reusable components
│   ├── header.php         # Header navigation
│   └── footer.php         # Footer content
├── index.php              # Homepage
├── login.php              # User login page
├── register.php           # User registration page
├── dashboard.php          # User dashboard
├── pet-details.php        # Individual pet details
├── pets.php               # Pet listings page
└── README.md              # This file
```

## Key Features Explained

### Pet Filtering
The application includes advanced filtering options:
- **Species**: Filter by Dogs, Cats, etc.
- **Size**: Small, Medium, Large
- **Age Groups**: Young (0-2), Adult (3-7), Senior (8+)

### Adoption Process
1. User browses available pets
2. User clicks "Adopt Me" button
3. Modal opens with adoption form
4. User submits request with personal message
5. Admin reviews and approves/rejects request
6. User receives notification of decision

### Admin Dashboard
- Statistics overview (total pets, adoptions, pending requests)
- Quick actions for common tasks
- Recent adoption requests table
- Links to management pages

### Security Features
- Password hashing using PHP's `password_hash()`
- Session management
- SQL injection prevention using prepared statements
- Input validation and sanitization
- Admin access control

## Customization

### Adding New Pet Species
1. Update the species dropdown in filtering forms
2. Add new species options in the pet management forms
3. Update validation rules if needed

### Styling Customization
The main CSS file (`assets/css/style.css`) uses:
- CSS Grid and Flexbox for layouts
- CSS Custom Properties for colors
- Responsive design with mobile-first approach
- Smooth animations and transitions

### Database Customization
You can extend the database by:
- Adding new fields to the `pets` table
- Creating additional tables for features like favorites
- Adding more user profile fields

## Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Verify XAMPP MySQL is running
   - Check database credentials in `config/database.php`
   - Ensure database was imported correctly

2. **Images Not Loading**
   - Check internet connection (sample images use Unsplash)
   - Verify image URLs in database
   - Consider hosting images locally for production

3. **Login Issues**
   - Clear browser cache and cookies
   - Verify user exists in database
   - Check for PHP session errors

4. **Permission Errors**
   - Ensure proper file permissions
   - Check XAMPP installation directory permissions

### Getting Help
- Check XAMPP error logs: `xampp/apache/logs/error.log`
- Enable PHP error reporting for development
- Use browser developer tools for frontend issues

## Future Enhancements

Possible features to add:
- Email notifications for adoption updates
- Advanced search with location-based filtering
- Pet favorites system
- Photo gallery for each pet
- Adoption application form with more details
- Payment processing for adoption fees
- Social media integration
- Mobile app version

## License

This project is created for educational purposes. Feel free to use and modify as needed.

## Contributing

To contribute to this project:
1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

---

**Happy Pet Adopting! 🐾**
