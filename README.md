# RSS Social Media Scheduler (CodeIgniter 3)

A social media post scheduler that fetches content from RSS feeds, allows for curation and platform assignment, and manages publication workflow.

## Features
- **RSS Import**: Fetch posts from any RSS feed URL.
- **Post Management**: Edit, delete, and reorder posts with a drag-and-drop interface.
- **Platform Assignment**: Assign posts to specific platforms (Facebook, X/Twitter, LinkedIn, Instagram, etc.).
- **Dashboard**: Filter posts by platform and view scheduled content.
- **Sorting**: Sort imported posts by date (ASC/DESC).

## Prerequisites
- **PHP** >= 7.4 (Tested on PHP 8.2)
- **MySQL/MariaDB**
- **Composer** (for dependency) 
- **Apache/Nginx** or PHP built-in server

## Installation & Setup

### 1. Clone the Repository
```bash
git clone <repository_url>
cd rss-scheduler/ci3_app
```

### 2. Install Dependencies
Run composer to install CodeIgniter dependencies and libraries (like SimplePie).
```bash
composer install
```

### 3. Database Setup
1. Create a MySQL database (e.g., `rss-s`).
2. Import the database schema (if provided) or ensure the following tables exist: `posts`, `platforms`, `post_platform`.
3. Configure database credentials in `application/config/database.php`:
   ```php
   $db['default'] = array(
       'hostname' => '127.0.0.1',
       'username' => 'your_username',
       'password' => 'your_password',
       'database' => 'rss-s',
       ...
   );
   ```

### 4. Application Configuration
Open `application/config/config.php` and set the base URL:
```php
$config['base_url'] = 'http://localhost/rss-scheduler/ci3_app/';
```
*Note: Adjust the URL if you are running on a different port or domain.*

## How to Run

### Using XAMPP/MAMP/WAMP
1. Place the project folder in your `htdocs` or `www` directory.
2. Start Apache and MySQL services.
3. Access the app via browser: `http://localhost/rss-scheduler/ci3_app/`

### Using PHP Built-in Server
You can also serve the application directly for testing:
```bash
cd ci3_app
php -S localhost:8080
```
Then access `http://localhost:8080` in your browser.

## Project Structure
- **application/controllers**: Contains logic for Posts, RSS import, etc. (`Posts.php`, `Rss.php`).
- **application/models**: Database interactions (`Post_model.php`, `Platform_model.php`).
- **application/views**: HTML templates (`posts/`, `rss/`, `templates/`).
- **assets/**: CSS and JavaScript files.

## Troubleshooting
- **404 Errors**: Ensure `.htaccess` is present and `mod_rewrite` is enabled.
- **Blank Pages**: Check logs in `application/logs`. Ensure `vendor/autoload.php` is generated.
