# Luxury Hotel Restaurant Website

A beautiful, fully-functional hotel/restaurant website built with HTML, CSS, JavaScript, and PHP with MySQL database integration.

## Features

### Pages
1. **Home** - Landing page with featured menu items and restaurant highlights
2. **About Us** - Complete information about the restaurant, mission, and values
3. **Menu** - Comprehensive menu with categories (Fish & Seafood, Premium Meat, Vegetarian, Drinks, Juices)
4. **Order** - Online ordering system with form validation
5. **Gallery** - Visual gallery of dishes with links to order
6. **Contact Us** - Contact form and customer message system
7. **Login/Dashboard** - User authentication and order management
8. **Logout** - Session management

### Technical Features
- ✅ Responsive design (works on desktop, tablet, mobile)
- ✅ HTML tables for menu presentation
- ✅ CSS classes and divisions for styling
- ✅ JavaScript form validation
- ✅ PHP backend with MySQL database
- ✅ User login/logout functionality
- ✅ Order management system
- ✅ Message storage in database
- ✅ Session management
- ✅ Modern gradient UI with smooth animations

## Installation & Setup

### Step 1: Create Database

1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create a new database named `hotel_restaurant`
3. Go to the "Import" tab
4. Select the file: `database/database.sql`
5. Click "Go" to import the database

### Step 2: Configure Files

The database configuration is already set in `/includes/db_config.php`:
- Server: localhost
- Username: root
- Password: (empty)
- Database: hotel_restaurant

### Step 3: Access the Website

1. Open your browser
2. Navigate to: `http://localhost/INDIVIDUAL%20WEB%20PROGRAMMING%20PROJECT/PROJECT%20THREE/`
3. Or: `http://localhost/[PROJECT_PATH]/index.php`

## Demo Credentials

- **Email:** demo@hotel.com
- **Password:** password123

(Use these to login and view the dashboard with order history)

## File Structure

```
PROJECT THREE/
├── index.php                 # Home page
├── about.php                 # About Us page
├── menu.php                  # Menu page with HTML tables
├── order.php                 # Order form page
├── gallery.php               # Gallery with images
├── contact.php               # Contact form page
├── login.php                 # Login page
├── dashboard.php             # User dashboard (after login)
├── logout.php                # Logout functionality
├── css/
│   └── style.css            # All styling with classes and divisions
├── js/
│   └── script.js            # Form validation and interactivity
├── includes/
│   └── db_config.php        # Database configuration and connection
├── database/
│   └── database.sql         # SQL file to create database and tables
└── images/                  # Directory for images (currently using SVG placeholders)
```

## Database Tables

### users
- id (primary key)
- email (unique)
- password
- full_name
- phone
- created_at

### orders
- id (primary key)
- user_id (foreign key)
- full_name
- email
- phone
- menu_item
- address
- order_date
- status
- created_at

### messages
- id (primary key)
- full_name
- email
- phone
- location
- message
- created_at

## Form Validations

### Order Form Validation
- Full Name: Required
- Email: Valid email format required
- Phone: 10+ digits required
- Menu Item: Selection required
- Address: Required
- Date: Must be today or later

### Contact Form Validation
- Full Name: Required
- Email: Valid email format required
- Phone: 10+ digits required
- Location: Required
- Message: Minimum 10 characters

### Login Validation
- Email: Valid email format required
- Password: Minimum 6 characters

## CSS Features

- Modern gradient backgrounds
- Responsive grid layouts
- Smooth transitions and hover effects
- Mobile-first design
- Accessible color contrasts
- Professional typography

## JavaScript Functionality

- Email validation regex
- Phone number formatting
- Form validation on submit
- Alert messages
- Minimum date setting for orders
- Active navigation link highlighting
- Smooth scrolling

## Menu Items Included

### Fish & Seafood
- Grilled Salmon - $52
- Grilled Fish - $45
- Shrimp Scampi - $48
- Lobster Tail - $65
- Mixed Seafood Platter - $68

### Premium Meat
- Filet Mignon - $58
- Ribeye Steak - $54
- Lamb Chops - $52
- Chicken Piccata - $38
- Duck Confit - $48

### Vegetarian
- Risotto al Tartufo - $35
- Eggplant Parmesan - $28
- Grilled Vegetables - $22
- Mushroom Pasta - $32

### Premium Drinks
- Red Wine - $18-45
- White Wine - $16-42
- Champagne - $35-65
- Craft Cocktails - $12-16
- Beer Selection - $6-10

### Fresh Juices & Beverages
- Fresh Orange Juice - $6
- Fresh Mango Juice - $7
- Mixed Berry Smoothie - $8
- Green Detox Juice - $8
- Watermelon Cooler - $6
- Iced Tea - $5

## How to Use

### For Customers
1. Browse the menu on the Menu page
2. View gallery images
3. Click any gallery image to go to Order page
4. Fill out order form with delivery details
5. Submit order (data saved to database)
6. Optionally login to track orders in dashboard

### For Admin/Testing
1. Login with demo credentials
2. View all your orders in the dashboard
3. See order status and delivery information

### To Add New Orders
1. Go to Order page (no login required)
2. Fill in customer details
3. Select menu item
4. Enter delivery date
5. Submit

### To Send Messages
1. Go to Contact Us page
2. Fill in message form
3. Submit (data saved to database)

## Browser Compatibility

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers

## Responsive Breakpoints

- Desktop: 1200px+
- Tablet: 768px - 1199px
- Mobile: Below 768px

## Color Scheme

- Primary Gradient: #667eea to #764ba2
- Accent Color: #ff6b6b
- Text: #333
- Background: #f4f4f4
- White: #ffffff

## Features to Enhance (Optional)

1. Add real images instead of SVG placeholders
2. Implement email notifications for orders
3. Add payment gateway integration
4. Create admin panel for managing orders
5. Add reviews and ratings system
6. Implement search functionality
7. Add wishlist feature
8. Multi-language support
9. Add SMS notifications
10. Implement inventory management

## Support & Contact

For questions or issues:
- Email: info@luxuryhotel.com
- Phone: +1 (555) 123-4567

---

**Last Updated:** April 20, 2026
**Version:** 1.0
**Created for:** Web Programming Project
