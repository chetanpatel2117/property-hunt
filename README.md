# Property Hunt - Dynamic Real Estate Platform

A comprehensive, fully dynamic real estate platform built for India with modern web technologies, complete database integration, and payment processing.

## 🎯 Features

### For Buyers
- ✓ Search and filter properties by location, price, type, features
- ✓ Save favorite properties
- ✓ Send inquiries to agents
- ✓ Shopping cart for multiple properties
- ✓ Razorpay payment integration
- ✓ User profile and order history

### For Sellers/Agents
- ✓ List properties with images and documents
- ✓ Property management dashboard
- ✓ Inquiry management
- ✓ Agent ratings and reviews
- ✓ Performance analytics

### For Administrators
- ✓ User management
- ✓ Property approvals
- ✓ Agent verification
- ✓ Order and transaction tracking
- ✓ Analytics dashboard

---

## 📋 Quick Start

### Fastest Setup (2 minutes)

1. **Download and Extract**
   ```bash
   # Already extracted in: c:\Users\cheta\Desktop\property hunt
   ```

2. **Start the Website**
   ```bash
   # Double-click START.bat (Windows)
   # Or run in terminal:
   cd "c:\Users\cheta\Desktop\property hunt"
   START.bat
   ```

3. **Choose Option 1: Start PHP Server**
   - Opens website at `http://localhost:8000`

4. **Setup Database**
   - Once server starts, visit `http://localhost:8000/status.html`
   - Click "Setup Database Now" button

5. **Access the Site**
   - Homepage: `http://localhost:8000`
   - Properties: `http://localhost:8000/properties.html`
   - Admin: `http://localhost:8000/admin/`

---

## 📁 Project Structure

```
property hunt/
├── web/                          # Frontend & Backend
│   ├── index.html               # Homepage
│   ├── properties.html          # Property listing
│   ├── property-detail.html     # Property details
│   ├── cart.html               # Shopping cart
│   ├── checkout.html           # Payment checkout
│   ├── login.html              # User login
│   ├── register.html           # User registration
│   ├── status.html             # System status checker
│   │
│   ├── admin/                  # Admin dashboard
│   │   ├── index.html
│   │   ├── agent.html
│   │   └── ...
│   │
│   ├── backend/                # PHP API Backend
│   │   ├── config.php          # Database configuration
│   │   ├── setup.php           # Database setup script
│   │   ├── api_properties.php  # Property API
│   │   ├── api_cart.php        # Cart API
│   │   ├── api_orders.php      # Orders API
│   │   ├── api_razorpay.php    # Payment API
│   │   ├── login.php           # User login
│   │   ├── register.php        # User registration
│   │   └── ... (more APIs)
│   │
│   ├── js/                     # JavaScript
│   │   └── ... (utility scripts)
│   │
│   └── styles.css              # Main stylesheet
│
├── db/                         # Database
│   └── database.sql           # Complete schema + sample data
│
├── DB_SETUP_GUIDE.md          # Detailed database setup guide
├── START.bat                  # Quick start script (Windows)
└── README.md                  # This file
```

---

## 🗄️ Database Schema

### 12 Core Tables

| Table | Purpose |
|-------|---------|
| **users** | User accounts (buyers, sellers, agents, builders) |
| **agents** | Agent/broker profiles and credentials |
| **properties** | Property listings with all details |
| **property_images** | Property photos and gallery |
| **property_documents** | Legal documents (RERA, deeds, etc.) |
| **favorites** | Saved properties by users |
| **inquiries** | Property inquiries from users |
| **reviews** | Agent ratings and reviews |
| **shopping_cart** | Shopping cart items |
| **orders** | Purchase orders |
| **order_items** | Individual items in orders |
| **admin_users** | Admin/staff accounts |

### Relationships
```
users (1) ──→ (M) agents
users (1) ──→ (M) properties (as owner)
agents (1) ──→ (M) properties (as managing agent)
properties (1) ──→ (M) property_images
properties (1) ──→ (M) property_documents
users (1) ──→ (M) favorites ←── (M) properties
users (1) ──→ (M) inquiries
users (1) ──→ (M) orders ──→ (M) order_items ←── properties
```

---

## 🔐 Default Test Accounts

Access the system with these credentials:

| Email | Password | Role | Purpose |
|-------|----------|------|---------|
| buyer@example.com | password123 | Buyer | Test buying features |
| agent@example.com | agent123 | Agent | Test agent features |
| builder@example.com | builder123 | Builder | Test builder features |
| admin@propertyhunt.com | admin@123 | Admin | Admin dashboard |

---

## 💳 Payment Integration

### Razorpay Setup
1. Get API keys from [Razorpay Dashboard](https://dashboard.razorpay.com)
2. Update in `web/backend/config.php`:
   ```php
   define('RAZORPAY_KEY_ID', 'your_key_id');
   define('RAZORPAY_KEY_SECRET', 'your_key_secret');
   ```
3. Payments processed securely via Razorpay

---

## ⚙️ Configuration

### Database Settings
Edit `web/backend/config.php`:
```php
define('DB_HOST', 'localhost');        // MySQL server
define('DB_USER', 'root');             // MySQL username
define('DB_PASS', '');                 // MySQL password
define('DB_NAME', 'property hunt');    // Database name
```

### Site Settings
Edit `web/index.html`:
```javascript
const SITE_URL = 'http://localhost:8000';
const API_URL = 'http://localhost:8000/backend';
```

---

## 📝 API Endpoints

All endpoints return JSON responses.

### Properties
```
GET  /backend/api_properties.php?limit=10&offset=0
GET  /backend/api_properties.php?id=1
GET  /backend/api_properties.php?city=Mumbai&price_min=1000000
```

### Users
```
POST /backend/register.php
POST /backend/login.php
GET  /backend/api_user.php
```

### Shopping Cart
```
POST /backend/api_cart.php     (add to cart)
GET  /backend/api_cart.php     (get cart)
POST /backend/api_cart.php     (remove from cart)
```

### Orders
```
POST /backend/api_orders.php       (create order)
GET  /backend/api_orders.php       (get orders)
POST /backend/api_razorpay.php     (process payment)
```

---

## 🚀 Deployment

### Production Setup (Linux/Ubuntu)

1. **Install Requirements**
   ```bash
   sudo apt update
   sudo apt install php-fpm nginx mysql-server
   ```

2. **Configure Nginx**
   ```nginx
   server {
       listen 80;
       server_name propertyhunt.com;
       root /var/www/propertyhunt/web;
       
       location ~ \.php$ {
           fastcgi_pass unix:/run/php/php-fpm.sock;
       }
   }
   ```

3. **Set Permissions**
   ```bash
   sudo chown -R www-data:www-data /var/www/propertyhunt
   sudo chmod -R 755 /var/www/propertyhunt
   ```

4. **Import Database**
   ```bash
   mysql -u root -p < /var/www/propertyhunt/db/database.sql
   ```

---

## 🐛 Troubleshooting

### Database Connection Failed
```
Error: "Connection refused"
Solution: Ensure MySQL is running
Windows:  net start MySQL80
Linux:    sudo service mysql start
```

### Port 8000 Already in Use
```
Solution: Use different port
php -S localhost:3000
```

### Permission Denied (Linux)
```
Solution: Fix file permissions
chmod -R 755 /path/to/property-hunt
```

### API Returns Empty Results
```
Solution: Check database has sample data
- Run setup.php to populate sample data
- Verify tables exist: SHOW TABLES;
```

---

## 📊 Sample Data

The database comes with sample data:
- **3 Users** (buyer, agent, builder)
- **1 Agent Profile** (Premium Properties)
- **3 Properties** (Villa, Apartment, Office)
- **4 Property Images** (with Unsplash links)
- **1 Admin Account** (super_admin)

To reset and reload sample data:
```bash
# In MySQL:
DROP DATABASE `property hunt`;

# Then run setup.php again
```

---

## 🎨 Frontend Technologies

- **HTML5** - Semantic markup
- **CSS3** - Modern styling with Tailwind
- **JavaScript (ES6+)** - Dynamic interactions
- **Responsive Design** - Mobile-first approach
- **Material Design Icons** - Professional UI

---

## ⚙️ Backend Technologies

- **PHP 7.4+** - Server-side logic
- **MySQL 5.7+** - Relational database
- **REST API** - Standard endpoints
- **JSON** - Data format
- **Prepared Statements** - SQL injection prevention
- **Password Hashing** - Secure authentication

---

## 📱 Browser Support

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+
- Mobile browsers (iOS Safari, Chrome Android)

---

## 📄 License

This project is proprietary. All rights reserved.

---

## 👨‍💻 Support

### Getting Help
1. Check `DB_SETUP_GUIDE.md` for database issues
2. Review API endpoints documentation above
3. Check browser console (F12) for errors
4. Check server logs in `web/backend/api_errors.log`

### Common Issues
- [Database Setup Guide](DB_SETUP_GUIDE.md)
- Status Check: `http://localhost:8000/status.html`
- System Health: Check database tables and API responses

---

## 🔄 Development Workflow

### Adding a New Property API Feature

1. **Create database migration** (if needed)
2. **Add PHP endpoint** in `web/backend/api_properties.php`
3. **Test with curl or Postman**
4. **Add frontend integration** in HTML/JS
5. **Test in browser**

### Example: Add property filter
```php
// In api_properties.php
if (isset($_GET['min_price'])) {
    $min_price = floatval($_GET['min_price']);
    $query .= " AND p.price >= $min_price";
}
```

---

## 📈 Performance Optimization

- Database indexes on frequently searched columns
- Pagination (limit/offset) for large datasets
- Image optimization and lazy loading
- Caching strategies
- Minified CSS/JS in production

---

## 🔒 Security Features

- ✓ Password hashing (MD5, should upgrade to bcrypt)
- ✓ Prepared statements (SQL injection prevention)
- ✓ CORS headers configured
- ✓ Input validation and sanitization
- ✓ Admin authentication
- ✓ User role-based access

---

## 📚 Documentation

- [Database Setup Guide](DB_SETUP_GUIDE.md)
- [API Reference](#-api-endpoints)
- Code comments in PHP files
- Inline documentation in JavaScript

---

## ✨ Future Enhancements

- [ ] Mobile app (React Native)
- [ ] Advanced search filters
- [ ] Video property tours
- [ ] Virtual property walk-throughs
- [ ] AI-powered property recommendations
- [ ] Live chat support
- [ ] SMS notifications
- [ ] Multi-language support
- [ ] Dark mode
- [ ] Progressive Web App (PWA)

---

**Property Hunt v1.0** - Built for India's Real Estate Market

Last Updated: 2026-06-17
