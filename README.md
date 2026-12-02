# Formulario de contacto (PHP + MySQL)

Valida los datos en el servidor, usa consultas preparadas (PDO) para evitar inyección SQL, escapa la salida para evitar XSS y guarda los mensajes en MySQL.

## Cómo ejecutarlo
Necesitas PHP 8+ y MySQL (lo más fácil: XAMPP o MAMP).

1. Arranca MySQL.
2. Importa `schema.sql` (en phpMyAdmin: pestaña Importar, o `mysql -u root < schema.sql`).
3. Revisa los datos de conexión en `config.php`.
4. Ejecuta:
```bash
php -S localhost:8000
```
Abre http://localhost:8000

> Si lo subes a GitHub, no dejes contraseñas reales en `config.php`.
