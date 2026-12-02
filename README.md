# AppLocal

Aplicación PHP para registrar, editar y eliminar usuarios, y enviarles un correo de confirmación.

> **GitHub Pages:** [abre la vista previa](https://ovejilla93.github.io/applocal/). GitHub Pages no ejecuta PHP: la vista previa guarda los datos solo en el navegador y abre el cliente de correo. Para usar MySQL y enviar correos SMTP hace falta desplegar la aplicación PHP en un hosting compatible.

## Requisitos

- PHP 8.1 o superior con las extensiones `pdo_mysql` y `mbstring`.
- MySQL o MariaDB.
- Composer.

## Preparación

1. Crea la base de datos y la tabla:

   ```sh
   mysql -u root -p < schema.sql
   ```

2. Crea un usuario de base de datos local (sustituye la contraseña por una propia):

   ```sql
   CREATE USER 'applocal_user'@'localhost' IDENTIFIED BY 'elige-una-clave';
   GRANT ALL PRIVILEGES ON applocal_db.* TO 'applocal_user'@'localhost';
   ```

3. Instala PHPMailer:

   ```sh
   composer install
   ```

4. Configura la conexión a MySQL en el entorno del proceso PHP:

   ```sh
   export DB_HOST=localhost
   export DB_PORT=3306
   export DB_NAME=applocal_db
   export DB_USER=applocal_user
   export DB_PASSWORD='tu-clave-de-mysql'
   ```

## Envío de correos

El botón de correo usa SMTP. Configura estos valores antes de iniciar PHP; no guardes contraseñas en los archivos del proyecto:

```sh
export SMTP_HOST=smtp.gmail.com
export SMTP_PORT=587
export SMTP_ENCRYPTION=tls
export SMTP_USER='tu-cuenta@gmail.com'
export SMTP_PASSWORD='tu-contraseña-de-aplicación'
export SMTP_FROM='tu-cuenta@gmail.com'
export SMTP_FROM_NAME='AppLocal'
```

Para Gmail, `SMTP_PASSWORD` debe ser una contraseña de aplicación creada en la cuenta remitente. El envío requiere conexión a Internet y credenciales SMTP válidas. `SMTP_ADMIN_EMAIL` es opcional y agrega una copia (CC).

## Iniciar la página

Desde la carpeta del proyecto, ejecuta:

```sh
php -S 127.0.0.1:8000
```

Abre <http://127.0.0.1:8000>. Puedes registrar usuarios en el formulario y editar, enviar correo o eliminar desde la tabla.
