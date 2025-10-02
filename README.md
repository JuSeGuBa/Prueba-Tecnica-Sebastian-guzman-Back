# Navegar al directorio backend

cd backend

# Instalar dependencias

composer install

# Configurar entorno (si no existe)

cp .env.example .env
php artisan key:generate

# Configurar base de datos en .env (YA CONFIGURADO)

# DB_CONNECTION=mysql

# DB_HOST=127.0.0.1

# DB_PORT=3306

# DB_DATABASE=tareas

# DB_USERNAME=root

# DB_PASSWORD=sebastiano0

# Ejecutar migraciones

php artisan migrate

# Iniciar servidor

php artisan serve
