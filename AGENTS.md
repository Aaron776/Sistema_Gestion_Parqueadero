# AGENTS.md - Sistema de Gestion de Parqueaderos

## Project Overview
This is a PHP-based parking management system using MVC architecture with PostgreSQL database. It includes user roles (admin, operador, cliente), vehicle management, parking space management, and tariff systems.

## Build/Lint/Test Commands

### No Built-in Test Framework
This project does not currently have automated tests. If adding tests:
```bash
# PHP Unit (recommended)
composer require --dev phpunit/phpunit
./vendor/bin/phpunit

# Run single test
./vendor/bin/phpunit --filter testMethodName tests/

# Codeception (alternative)
composer require --dev codeception/codeception
```

### Dependency Management
```bash
# Install dependencies
composer install

# Add PHPMailer
composer require phpmailer/phpmailer
```

### PHP Code Quality Tools (Optional)
```bash
# PHP_CodeSniffer (linting)
composer require --dev squizlabs/php_codesniffer
./vendor/bin/phpcs --standard=PSR12 controladores/ modelos/

# PHPStan (static analysis)
composer require --dev phpstan/phpstan
./vendor/bin/phpstan analyse -l max controladores/ modelos/
```

### Running the Application
- Requires XAMPP with PostgreSQL
- Database: `sistema_gestion_parqueaderos`
- Start Apache and PostgreSQL services
- Access via `http://localhost/Sistema_Gestion_Parqueaderos`

## Code Style Guidelines

### Architecture
- **MVC Pattern**: Controllers in `controladores/`, Models in `modelos/`, Views in root/admin/cliente/operador/
- **File Naming**: Use PascalCase for class files (`UsuarioModelo.php`, `loginControlador.php`)
- **Directory Structure**:
  - `controladores/` - Request handling and business logic
  - `modelos/` - Database interactions
  - `conexion/` - Database and session connections
  - `autorizacion/` - Authentication middleware
  - `helpers/` - Utility classes
  - `templates/` - Reusable view components

### Naming Conventions
- **Classes**: PascalCase (`class UsuarioModelo`)
- **Methods**: camelCase (`public function login()`)
- **Variables**: camelCase (`$email`, `$password_encriptada`)
- **Constants**: UPPER_CASE with underscores
- **Controllers**: End with "Controlador" suffix
- **Models**: End with "Modelo" suffix
- **Language**: Spanish for function names, comments, and user-facing text

### PHP Style
- Use `<?php` opening tag (no short tags `<?`)
- Always use `require_once __DIR__ . '/path'` for includes
- Use strict comparison (`===`, `!==`) where possible
- Use prepared statements for all database queries:
```php
$sql = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email");
$sql->bindParam(':email', $email, PDO::PARAM_STR);
$sql->execute();
```
- Use `exit` or `exit()` after `header()` redirects
- Initialize all variables before use

### Security Guidelines
- **Passwords**: Always hash with `password_hash()` / `password_verify()`
- **SQL Injection**: Use prepared statements (PDO)
- **XSS**: Escape output with `htmlspecialchars()` in views
- **Session**: Use `session_regenerate_id(true)` on login
- **Input**: Sanitize with `trim()`, validate with `filter_var()`
- **Error Handling**: Use try-catch for database operations

### Error Handling
```php
try {
    $conexion = new PDO("pgsql:host=$host;dbname=$dbname", $user, $pass);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
```

### Session Configuration
Use secure session settings:
```php
session_start([
    'cookie_secure' => false,  // true in production with HTTPS
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'use_strict_mode' => true,
]);
```

### Type Hints (Recommended)
Add type hints when modifying code:
```php
public function login(string $email, string $password): array|false
public function obtenerUsuarios(int $limit, int $offset): array
```

### Authorization
- Protect pages with `autorizacion/auth.php`
- Check role with `$_SESSION['rol']`
- Use role-based redirects (admin → dash_admin.php, etc.)

### Database Conventions
- Use PostgreSQL with PDO
- Table names: lowercase with underscores (`usuarios`, `espacios`, `tarifas`)
- Columns: lowercase (`id_usuario`, `password_encriptada`)
- Boolean values: `'true'` / `'false'` (strings) or `true`/`false`

### Frontend Integration
- Use SweetAlert2 for JavaScript alerts
- Use Chart.js for visualizations
- Use Font Awesome 6 for icons
- Use Plus Jakarta Sans font

### Git Conventions
- No commits unless explicitly requested
- Use meaningful commit messages
- Do not commit credentials or `.env` files

### Common Issues
- Hardcoded credentials in `conexion/bd.php` - use environment variables
- Mixed password verification (`password_verify` OR plain compare - should standardize)
- Some inconsistencies in error handling approaches

### Adding New Features
1. Create model in `modelos/` for database operations
2. Create controller in `controladores/` for logic
3. Create view files in appropriate role directory
4. Add navigation links in `templates/sidebar.php`
5. Test manually in browser
