# Link Mapper

A PHP-based link mapping system that allows creating and managing collections of categorized links. Designed for creating short URL redirects where a single URL can display a curated list of links with optional categorization.

## Features

- Create link collections accessible via friendly URLs
- Edit and manage link mappings through a web interface
- Categorize links with custom categories and Font Awesome icons
- Data encryption for stored links and titles
- MySQL database backend

## Requirements

- PHP 7.0 or higher
- MySQL 5.6 or higher
- OpenSSL PHP extension (for encryption)
- MySQLi PHP extension

## Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/pxl-research/link-mapper.git
   ```

2. Set up the MySQL database with the following tables:

   ```sql
   CREATE TABLE categories (
       id VARCHAR(255) PRIMARY KEY,
       name TEXT,
       icon VARCHAR(255)
   );

   CREATE TABLE menus (
       id VARCHAR(255) PRIMARY KEY,
       name VARCHAR(255) UNIQUE
   );

   CREATE TABLE menu_links (
       id VARCHAR(255) PRIMARY KEY,
       menu_id VARCHAR(255),
       category_id VARCHAR(255),
       link TEXT,
       title TEXT,
       FOREIGN KEY (menu_id) REFERENCES menus(id),
       FOREIGN KEY (category_id) REFERENCES categories(id)
   );
   ```

3. Configure the database connection in `db/DBConnectionProvider.php`:
   ```php
   private static $servername = "your_server";
   private static $username = "your_username";
   private static $password = "your_password";
   private static $databasename = "your_database";
   ```

4. Update the base URLs in `constants.php`:
   ```php
   define('BASE_URL', 'https://your-domain.com/lnk/', true);
   define('BACKEND_URL', 'https://your-domain.com/linkm/', true);
   ```

5. Generate a new encryption key and update it in `db/Crypto.php`:
   ```php
   public static $DB_KEY = 'your_generated_base64_key';
   ```
   
   To generate a new key, create a temporary PHP script:
   ```php
   <?php
   require_once('db/Crypto.php');
   echo Crypto::generateKey();
   ```
   Run this script once and copy the output to use as your `$DB_KEY` value.

6. Configure your web server to route requests to `index.php`.

## Usage

### Viewing Links

Access a link collection by navigating to:
```
https://your-domain.com/lnk/{collection-name}
```

If the collection doesn't exist, it will be created automatically and you'll be redirected to the edit page.

### Editing Links

To edit a link collection, navigate to:
```
https://your-domain.com/lnk/{collection-name}/edit
```

From the edit page, you can:
- Add link titles
- Add link URLs
- Assign categories to links
- Save the link collection

### Managing Categories

Access the category management page at:
```
https://your-domain.com/linkm/category_form.php
```

From here you can:
- View existing categories
- Add new categories with names and Font Awesome icons

## Project Structure

```
link-mapper/
├── index.php           # Main entry point for viewing/routing links
├── editform.php        # Form for editing link collections
├── storelinks.php      # Endpoint for saving link data
├── category_form.php   # Category management interface
├── storecat.php        # Endpoint for saving categories
├── constants.php       # Application constants and URLs
├── autoloader.php      # Class autoloader
├── dao/                # Data Access Objects
│   ├── Tables.php      # Database table/column constants
│   ├── Category.php    # Category entity
│   ├── Link.php        # Link entity
│   └── Menu.php        # Menu (collection) entity
└── db/                 # Database layer
    ├── Database.php    # Database query methods
    ├── Dal.php         # Data Access Layer
    ├── DaoBase.php     # Base class for entities
    ├── DBConnectionProvider.php  # Database connection
    └── Crypto.php      # Encryption utilities
```

## Security Notes

- The application uses AES-256-CBC encryption for sensitive data (links, titles)
- Base64 encoding is used for IDs and keys
- **Important**: Database credentials and encryption keys should be stored securely and not committed to version control
- Consider using environment variables for sensitive configuration. For example, modify `DBConnectionProvider.php` to use:
  ```php
  private static $servername = getenv('DB_HOST') ?: 'localhost';
  private static $username = getenv('DB_USER');
  private static $password = getenv('DB_PASS');
  private static $databasename = getenv('DB_NAME');
  ```
- Alternatively, create a `config.php` file (excluded from version control via `.gitignore`) to store sensitive values

## License

This project is part of PXL Research.
