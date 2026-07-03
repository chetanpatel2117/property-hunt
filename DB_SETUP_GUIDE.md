# Property Hunt - Database Setup Guide

## Quick Start

### Option 1: Using PHP Built-in Server + MySQL (RECOMMENDED)

#### Prerequisites
- PHP 7.4+ installed
- MySQL 5.7+ or MariaDB installed and running

#### Steps

1. **Start MySQL Service**
   ```bash
   # Windows
   net start MySQL80
   # OR
   net start MariaDB
   ```

2. **Start PHP Built-in Server**
   ```bash
   cd "c:\Users\cheta\Desktop\property hunt\web"
   php -S localhost:8000
   ```

3. **Run Database Setup**
   - Open browser: `http://localhost:8000/backend/setup.php`
   - You should see: 
   ```json
   {
     "success": true,
     "message": "Setup complete. 243 statements executed, 0 errors.",
     "tables": {
       "users": true,
       "agents": true,
       "properties": true,
       ...
     }
   }
   ```

4. **Access the Website**
   - Homepage: `http://localhost:8000/index.html`
   - Properties: `http://localhost:8000/properties.html`
   - Admin: `http://localhost:8000/admin/`

---

### Option 2: Using Docker (ADVANCED)

```bash
# Create docker-compose.yml in project root
docker-compose up -d

# Access at http://localhost:8080
```

---

### Option 3: Using XAMPP/WAMP/LAMP

#### XAMPP (Windows)
1. Start Apache & MySQL from XAMPP Control Panel
2. Place project in `C:\xampp\htdocs\property-hunt`
3. Access: `http://localhost/property-hunt/web`
4. Run setup: `http://localhost/property-hunt/web/backend/setup.php`

#### WAMP (Windows)
1. Start WAMP services
2. Place project in `C:\wamp64\www\property-hunt`
3. Access: `http://localhost/property-hunt/web`

---

## Database Structure

### 12 Core Tables
- **users** - User accounts (buyers, sellers, agents, builders)
- **agents** - Agent profiles and credentials
- **properties** - Property listings
- **property_images** - Property photos
- **property_documents** - Legal documents (RERA, deeds, etc.)
- **favorites** - Saved properties
- **inquiries** - Property inquiries
- **reviews** - Agent reviews
- **shopping_cart** - Shopping cart items
- **orders** - Purchase orders
- **order_items** - Items in orders
- **admin_users** - Admin login accounts

### Default Users for Testing
| Email | Password | Role | Purpose |
|-------|----------|------|---------|
| buyer@example.com | password123 | Buyer | Test buyer features |
| agent@example.com | agent123 | Agent | Test agent features |
| builder@example.com | builder123 | Builder | Test builder features |
| admin@propertyhunt.com | admin@123 | Admin | Admin panel access |

### Sample Properties
- Modern Luxury Villa (₹50L) - Mumbai
- 3BHK Apartment (₹25L) - Bangalore
- Commercial Office (₹1.5Cr) - Pune

---

## After Setup

### 1. User Registration
- Users can register at `/register.html`
- Email verification is optional (flag: is_verified)

### 2. Property Listing
- Add properties via seller dashboard
- Upload images automatically stored
- Properties show in `/properties.html`

### 3. Shopping Cart & Orders
- Users can add properties to cart at `/cart.html`
- Checkout via `/checkout.html`
- Razorpay payment integration active

### 4. Admin Panel
- Access at `/admin/` (currently under development)
- Manage users, properties, agents
- View orders and inquiries

---

## Troubleshooting

### "Database connection refused"
**Solution**: Ensure MySQL is running
```bash
# Check if MySQL is running
net start MySQL80

# If not installed, install via:
# 1. MySQL Community Server: https://dev.mysql.com/downloads/
# 2. Or MariaDB: https://mariadb.org/download/
```

### "database.sql file not found"
**Solution**: File should be at `db/database.sql`
```bash
# Check file exists
dir "c:\Users\cheta\Desktop\property hunt\db"
```

### "Tables already exist"
**Solution**: Safe to run again - uses IF NOT EXISTS
- Or drop database: `DROP DATABASE 'property hunt';`

### Port 8000 already in use
**Solution**: Use different port
```bash
php -S localhost:3000  # Use port 3000 instead
```

---

## Configuration

### Edit `web/backend/config.php` to change:
```php
define('DB_HOST', 'localhost');      // Database server
define('DB_USER', 'root');           // MySQL user
define('DB_PASS', '');               // MySQL password
define('DB_NAME', 'property hunt');  // Database name
```

---

## Database Backup

### Export
```bash
mysqldump -u root "property hunt" > backup.sql
```

### Import
```bash
mysql -u root < backup.sql
```

---

## Next Steps

1. ✅ Database setup complete
2. Start PHP server
3. Run setup.php
4. Access website
5. Create test listings
6. Customize frontend/backend as needed

---

## Support

- Check browser console (F12) for errors
- Check server logs in `web/backend/api_errors.log`
- Verify MySQL connection in `config.php`

---

**Property Hunt v1.0** - Dynamic Real Estate Platform for India
