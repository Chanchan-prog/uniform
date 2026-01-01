# Installation Guide
## School Uniform Inventory Management System

### Quick Start Guide

Follow these steps to set up the system on your local machine or server.

---

## Prerequisites

Before installation, ensure you have:

- ✅ PHP 8.0 or higher
- ✅ MySQL 5.7+ or MariaDB 10.3+
- ✅ Apache Web Server
- ✅ XAMPP (Windows) or LAMP (Linux) installed

---

## Installation Steps

### 1. Extract/Clone Project Files

**For XAMPP (Windows):**
```
Extract project to: C:\xampp\htdocs\uniform
```

**For Linux:**
```bash
# Extract to web root
sudo cp -r uniform /var/www/html/
# Or use your preferred location
```

### 2. Create Database

**Option A: Using phpMyAdmin**
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Click "New" to create a database
3. Name it: `uniform_inventory`
4. Click "Import" tab
5. Choose file: `database/schema.sql`
6. Click "Go"

**Option B: Using MySQL Command Line**
```bash
mysql -u root -p
source /path/to/uniform/database/schema.sql
exit
```

### 3. Configure Database Connection

Edit `config/database.php`:

```php
define('DB_HOST', 'localhost');      // Usually 'localhost'
define('DB_USER', 'root');           // Your MySQL username
define('DB_PASS', '');               // Your MySQL password (empty for XAMPP default)
define('DB_NAME', 'uniform_inventory');
```

### 4. Configure Base URL

Edit `config/config.php`:

```php
// For local development:
define('BASE_URL', 'http://localhost/uniform/');

// For production:
// define('BASE_URL', 'https://yourdomain.com/');
```

### 5. Set File Permissions (Linux only)

```bash
cd /var/www/html/uniform
sudo chmod -R 755 .
sudo chown -R www-data:www-data .
```

### 6. Start Services

**XAMPP:**
1. Open XAMPP Control Panel
2. Start Apache
3. Start MySQL

**Linux:**
```bash
sudo systemctl start apache2
sudo systemctl start mysql
```

### 7. Access the System

Open your web browser and navigate to:
```
http://localhost/uniform/
```

---

## Default Login Credentials

⚠️ **IMPORTANT: Change these passwords immediately after first login!**

| Role | Username | Password |
|------|----------|----------|
| Admin | `admin` | `admin123` |
| Staff | `staff` | `staff123` |
| Student | `student` | `student123` |

---

## Verification Checklist

After installation, verify:

- [ ] Database `uniform_inventory` exists
- [ ] All tables are created (users, uniforms, uniform_logs, inventory_logs)
- [ ] Default users are inserted
- [ ] Can access login page at `http://localhost/uniform/`
- [ ] Can login with default admin credentials
- [ ] Admin dashboard loads correctly
- [ ] Database connection works (no errors)

---

## Troubleshooting

### Database Connection Failed

**Problem:** "Database connection failed" error

**Solutions:**
1. Check MySQL service is running
2. Verify database credentials in `config/database.php`
3. Ensure database `uniform_inventory` exists
4. Check MySQL user has proper permissions

### 404 Not Found

**Problem:** Page not found errors

**Solutions:**
1. Verify BASE_URL in `config/config.php`
2. Check file paths are correct
3. Ensure Apache mod_rewrite is enabled
4. Check `.htaccess` file exists

### Session Errors

**Problem:** "Headers already sent" or session errors

**Solutions:**
1. Ensure no output before `session_start()`
2. Check PHP error reporting settings
3. Verify file permissions
4. Clear browser cookies

### Permission Denied (Linux)

**Problem:** Cannot write to files or directories

**Solutions:**
```bash
sudo chmod -R 755 /var/www/html/uniform
sudo chown -R www-data:www-data /var/www/html/uniform
```

---

## Post-Installation Steps

1. **Change Default Passwords**
   - Login as admin
   - Go to "Manage Users"
   - Update passwords for all default users

2. **Add Sample Data (Optional)**
   - The schema includes sample uniforms
   - You can add more via Admin/Staff panel

3. **Configure Security**
   - Review `.htaccess` settings
   - Update BASE_URL for production
   - Enable HTTPS in production

4. **Backup Database**
   - Regular backups recommended
   - Export via phpMyAdmin or mysqldump

---

## Production Deployment

For production deployment:

1. **Update Configuration:**
   ```php
   // config/config.php
   error_reporting(0);
   ini_set('display_errors', 0);
   define('BASE_URL', 'https://yourdomain.com/');
   ```

2. **Database Security:**
   - Use strong database passwords
   - Create dedicated database user
   - Limit database user permissions

3. **Server Security:**
   - Enable HTTPS/SSL
   - Configure firewall
   - Regular security updates

4. **Performance:**
   - Enable PHP OPcache
   - Configure MySQL query cache
   - Use CDN for static assets

---

## Support

If you encounter issues:

1. Check error logs (PHP and Apache)
2. Verify all prerequisites are met
3. Review configuration files
4. Check database connection

---

## Next Steps

After successful installation:

1. ✅ Login and explore the system
2. ✅ Add your first uniform items
3. ✅ Create additional users
4. ✅ Test issue/return functionality
5. ✅ Review reports and analytics

---

**Installation Complete! 🎉**

You're now ready to use the School Uniform Inventory Management System.

