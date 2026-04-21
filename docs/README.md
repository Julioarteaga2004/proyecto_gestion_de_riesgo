# SRARO — Sistema de Reportes Anónimos de Riesgos Ocupacionales

## Descripción
SRARO es un sistema web para reportes anónimos de riesgos ocupacionales, desarrollado en PHP con MySQL. Permite a los usuarios reportar incidentes de manera segura, con validación por inspectores y generación de informes.

## Requisitos
- PHP 8.2+
- MySQL 8.0+
- Apache 2.4+ (o servidor web compatible)
- XAMPP o similar para desarrollo local

## Instalación

### 1. Clonar o Copiar el Proyecto
```bash
# Si usas Git (opcional)
git clone <url-del-repositorio> sraro-avance6
cd sraro-avance6

# O copia los archivos a tu directorio web (ej: htdocs en XAMPP)
```

### 2. Configurar Variables de Entorno
- Copia `.env.example` a `.env`
- Edita `.env` con tus configuraciones locales:
```env
DB_HOST=localhost
DB_NAME=sraro_v6
DB_USER=root
DB_PASS=
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost/sraro-avance6
```

### 3. Configurar Apache
- Asegúrate de que `public/` sea el DocumentRoot
- O configura un VirtualHost apuntando a `public/`
- Habilita mod_rewrite si usas URLs amigables

### 4. Instalar Dependencias (si aplica)
```bash
# Si usas Composer (opcional para futuras extensiones)
composer install
```

## Configuración de la Base de Datos

### Cambios y Scripts Aplicados
El proyecto incluye varios scripts SQL para inicializar y actualizar la base de datos. Estos cambios se aplican automáticamente al ejecutar `init_database.php`.

#### Scripts DDL (Definición de Datos):
- **`db-scripts/ddl/esquema_v6.sql`**: Crea las tablas principales (reportes, organizaciones, usuarios, etc.)
- **`db-scripts/ddl/sraro_functions_v6.sql`**: Funciones SQL personalizadas
- **`db-scripts/ddl/sraro_stored_procedures_v6.sql`**: Procedimientos almacenados para operaciones complejas
- **`db-scripts/ddl/sraro_triggers_v6.sql`**: Triggers para automatizar actualizaciones

#### Scripts DML (Manipulación de Datos):
- **`db-scripts/dml/admin_user.sql`**: Inserta usuario administrador por defecto
- **`db-scripts/dml/data_inicial.sql`**: Datos iniciales (organizaciones, tipos de riesgo, etc.)
- **`db-scripts/dml/sample_data.sql`**: Datos de ejemplo para pruebas

### Inicializar la Base de Datos
1. Crea una base de datos vacía en MySQL llamada `sraro_v6`
2. Ejecuta el script de inicialización:
```bash
php init_database.php
```
Este script ejecutará todos los DDL y DML en orden, creando la estructura completa y poblando datos iniciales.

### Cambios Recientes en la Base de Datos
- **Versión 6**: Actualización completa del esquema con nuevas tablas para metadatos de ubicación, evidencias mejoradas, y procedimientos optimizados.
- **Funciones agregadas**: Cálculos automáticos de estadísticas, validaciones de integridad.
- **Triggers**: Actualización automática de contadores y timestamps.
- **Datos iniciales**: Usuario admin (usuario: admin, contraseña: admin123), organizaciones de ejemplo, tipos de riesgo predefinidos.

## Estructura del Proyecto

```
sraro-avance6/
├── bootstrap.php              ← Carga configuración y constantes
├── init_database.php          ← Inicializa BD (ejecutar una vez)
├── .env                       ← Variables de entorno (no compartir)
├── .env.example               ← Plantilla de configuración
├── classes/
│   ├── Database.php           ← Conexión y consultas a BD
│   └── Report.php             ← Modelo de reportes
├── controllers/
│   └── ReportController.php   ← Lógica de negocio
├── public/                    ← DocumentRoot
│   ├── index.php              ← Página principal
│   ├── login.php              ← Autenticación
│   ├── admin.php              ← Panel de administración
│   ├── export.php             ← Exportación de informes
│   ├── api/                   ← Endpoints REST JSON
│   │   ├── reports.php        ← API de reportes
│   │   └── export.php         ← API de exportación
│   └── assets/                ← Recursos estáticos
├── db-scripts/
│   ├── ddl/                   ← Scripts de creación
│   └── dml/                   ← Scripts de datos
├── uploads/                   ← Archivos subidos
├── testing-scripts/           ← Scripts de prueba
└── docs/
    └── README.md              ← Esta documentación
```

## Gestión de Rutas
Todas las rutas se definen en `bootstrap.php`. Para cambiar ubicaciones:
```php
define('UPLOADS_DIR', APP_ROOT . '/uploads');  // ← Modificar aquí
```

## Variables de Entorno (.env)

| Variable | Descripción | Valor por defecto |
|---|---|---|
| `DB_HOST` | Host de MySQL | `localhost` |
| `DB_NAME` | Nombre de la BD | `sraro_v6` |
| `DB_USER` | Usuario MySQL | `root` |
| `DB_PASS` | Contraseña MySQL | *(vacío)* |
| `APP_ENV` | `local` / `production` | `local` |
| `APP_DEBUG` | Mostrar errores | `true` |
| `APP_URL` | URL base | `http://localhost/sraro-avance6` |
| `UPLOAD_MAX_FILES` | Máximo archivos por reporte | `5` |
| `UPLOAD_MAX_BYTES` | Tamaño máximo por archivo | `52428800` (50 MB) |
| `VERIFY_CODE_TTL_MINUTES` | Vigencia código verificación | `10` |

## Uso

### Acceder al Sistema
- URL principal: `http://localhost/sraro-avance6/public/`
- Login admin: usuario `admin`, contraseña `admin123`

### Funcionalidades Principales
- **Reportes anónimos**: Usuarios pueden crear reportes con ubicación y evidencias
- **Validación**: Inspectores validan reportes
- **Informes**: Generación de PDFs ejecutivo y operativo
- **API**: Endpoints JSON para integración

### Exportación
- JSON: Para integración con otros sistemas
- PDF Ejecutivo: Resumen gerencial
- PDF Operativo: Detalle completo con ubicación y evidencias

## Desarrollo

### Scripts de Prueba
En `testing-scripts/`:
- `test_connection.php`: Verifica conexión a BD
- `test_db.php`: Pruebas de consultas
- `check_roles.php`: Verifica roles de usuario

### Logs y Depuración
- Errores se muestran si `APP_DEBUG=true`
- Logs en archivos de Apache o MySQL

## Producción

### Despliegue en Linux (AWS EC2)

#### 1. Preparación del Servidor
```bash
# Actualizar el sistema
sudo apt update && sudo apt upgrade -y

# Instalar utilidades básicas
sudo apt install -y curl wget unzip software-properties-common
```

#### 2. Instalar Apache
```bash
# Instalar Apache
sudo apt install -y apache2

# Habilitar módulos necesarios
sudo a2enmod rewrite
sudo a2enmod ssl
sudo a2enmod headers

# Iniciar y habilitar Apache
sudo systemctl enable apache2
sudo systemctl start apache2
```

#### 3. Instalar PHP 8.2+
```bash
# Agregar repositorio de PHP
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update

# Instalar PHP y extensiones requeridas
sudo apt install -y php8.2 php8.2-cli php8.2-fpm php8.2-mysql php8.2-xml php8.2-mbstring php8.2-curl php8.2-zip php8.2-gd php8.2-intl

# Instalar extensiones adicionales para PDFs
sudo apt install -y php8.2-imagick php8.2-bcmath

# Verificar instalación
php --version
```

#### 4. Instalar y Configurar MySQL
```bash
# Instalar MySQL Server
sudo apt install -y mysql-server

# Iniciar y habilitar MySQL
sudo systemctl enable mysql
sudo systemctl start mysql

# Configurar MySQL de forma segura
sudo mysql_secure_installation

# Crear base de datos y usuario
sudo mysql -u root -p << EOF
CREATE DATABASE sraro_a6 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'saro_user'@'localhost' IDENTIFIED BY 'tu_password_seguro_aqui';
GRANT ALL PRIVILEGES ON sraro_a6.* TO 'saro_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
EOF
```

#### 5. Configurar el Proyecto

```bash
# Crear directorio del proyecto
sudo mkdir -p /var/www/html/sraro-avance6
sudo chown -R www-data:www-data /var/www/html/sraro-avance6
sudo chmod -R 755 /var/www/html/sraro-avance6

# Subir archivos del proyecto
# (usar scp, rsync, o tu método preferido)

# Configurar .env para producción
cp .env.example .env
nano .env  # Editar con valores de producción
```

**Archivo .env para producción:**
```env
# Base de datos
DB_HOST=localhost
DB_NAME=sraro_a6
DB_USER=saro_user
DB_PASS=tu_password_seguro_aqui
DB_CHARSET=utf8mb4

# Aplicación
APP_ENV=production
APP_DEBUG=false
APP_URL=https://tu-dominio.com

# Correo (opcional)
MAIL_FROM=tu-email@tu-dominio.com
MAIL_FROM_NAME="Sistema SRARO"

# Subidas
UPLOAD_MAX_FILES=5
UPLOAD_MAX_BYTES=52428800

# Sesión
SESSION_DURATION_HOURS=8
```

#### 6. Configurar Apache Virtual Host

```bash
# Crear configuración del sitio
sudo nano /etc/apache2/sites-available/sraro.conf
```

**Contenido de /etc/apache2/sites-available/sraro.conf:**
```apache
<VirtualHost *:80>
    ServerName tu-dominio.com
    ServerAlias www.tu-dominio.com
    DocumentRoot /var/www/html/sraro-avance6/public
    
    <Directory /var/www/html/sraro-avance6/public>
        AllowOverride All
        Require all granted
        Options Indexes FollowSymLinks
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/sraro_error.log
    CustomLog ${APACHE_LOG_DIR}/sraro_access.log combined
    
    # Configuración de archivos estáticos
    <Location "/assets/">
        ExpiresActive on
        ExpiresDefault "access plus 1 month"
    </Location>
</VirtualHost>

<VirtualHost *:443>
    ServerName tu-dominio.com
    ServerAlias www.tu-dominio.com
    DocumentRoot /var/www/html/sraro-avance6/public
    
    SSLEngine on
    SSLCertificateFile /etc/ssl/certs/ssl-cert-snakeoil.pem
    SSLCertificateKeyFile /etc/ssl/private/ssl-cert-snakeoil.key
    
    <Directory /var/www/html/sraro-avance6/public>
        AllowOverride All
        Require all granted
        Options Indexes FollowSymLinks
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/sraro_ssl_error.log
    CustomLog ${APACHE_LOG_DIR}/sraro_ssl_access.log combined
</VirtualHost>
```

```bash
# Habilitar el sitio
sudo a2ensite sraro.conf
sudo a2dissite 000-default.conf

# Reiniciar Apache
sudo systemctl reload apache2
```

#### 7. Configurar Permisos y Directorios

```bash
# Directorio de uploads
sudo mkdir -p /var/www/html/sraro-avance6/uploads/case_photos
sudo mkdir -p /var/www/html/sraro-avance6/uploads/validation
sudo chown -R www-data:www-data /var/www/html/sraro-avance6/uploads
sudo chmod -R 755 /var/www/html/sraro-avance6/uploads

# Directorio de logs (opcional)
sudo mkdir -p /var/www/html/sraro-avance6/logs
sudo chown www-data:www-data /var/www/html/sraro-avance6/logs

# Archivos de configuración
sudo chown www-data:www-data /var/www/html/sraro-avance6/.env
sudo chmod 600 /var/www/html/sraro-avance6/.env
```

#### 8. Inicializar la Base de Datos

```bash
# Ejecutar script de inicialización
cd /var/www/html/sraro-avance6
sudo -u www-data php init_database.php
```

#### 9. Configurar SSL con Let's Encrypt (Recomendado)

```bash
# Instalar Certbot
sudo apt install -y certbot python3-certbot-apache

# Obtener certificado SSL
sudo certbot --apache -d tu-dominio.com -d www.tu-dominio.com

# Configurar renovación automática
sudo crontab -e
# Agregar: 0 12 * * * /usr/bin/certbot renew --quiet
```

#### 10. Configurar Firewall

```bash
# Instalar UFW
sudo apt install -y ufw

# Configurar reglas básicas
sudo ufw allow OpenSSH
sudo ufw allow 'Apache Full'
sudo ufw --force enable

# Verificar estado
sudo ufw status
```

#### 11. Configurar Backups

```bash
# Instalar herramientas de backup
sudo apt install -y mysqldump

# Crear script de backup
sudo nano /usr/local/bin/backup-sraro.sh
```

**Contenido de /usr/local/bin/backup-sraro.sh:**
```bash
#!/bin/bash
BACKUP_DIR="/var/backups/sraro"
DATE=$(date +%Y%m%d_%H%M%S)
DB_NAME="sraro_a6"
DB_USER="saro_user"
DB_PASS="tu_password_seguro_aqui"

# Crear directorio si no existe
mkdir -p $BACKUP_DIR

# Backup de base de datos
mysqldump -u $DB_USER -p$DB_PASS $DB_NAME > $BACKUP_DIR/db_backup_$DATE.sql

# Backup de archivos
tar -czf $BACKUP_DIR/files_backup_$DATE.tar.gz /var/www/html/sraro-avance6/uploads/

# Mantener solo los últimos 7 backups
find $BACKUP_DIR -name "db_backup_*.sql" -mtime +7 -delete
find $BACKUP_DIR -name "files_backup_*.tar.gz" -mtime +7 -delete

echo "Backup completado: $DATE"
```

```bash
# Hacer ejecutable y configurar cron
sudo chmod +x /usr/local/bin/backup-sraro.sh
sudo crontab -e
# Agregar: 0 2 * * * /usr/local/bin/backup-sraro.sh
```

#### 12. Monitoreo y Logs

```bash
# Instalar herramientas de monitoreo
sudo apt install -y htop iotop

# Ver logs de Apache
sudo tail -f /var/log/apache2/sraro_error.log
sudo tail -f /var/log/apache2/sraro_access.log

# Ver logs de PHP (si hay errores)
sudo tail -f /var/log/apache2/error.log

# Monitorear procesos
sudo htop
```

#### 13. Optimizaciones de Producción

```bash
# Configurar PHP para producción
sudo nano /etc/php/8.2/apache2/php.ini
```

**Cambios en php.ini:**
```ini
; Deshabilitar funciones peligrosas
disable_functions = exec,passthru,shell_exec,system,proc_open,popen,curl_exec,curl_multi_exec,parse_ini_file,show_source

; Configuración de memoria y tiempo
memory_limit = 256M
max_execution_time = 300
max_input_time = 60

; Configuración de archivos
upload_max_filesize = 50M
post_max_size = 50M
max_file_uploads = 5

; Configuración de sesiones
session.gc_maxlifetime = 28800
session.cookie_secure = 1
session.cookie_httponly = 1

; Logging
error_reporting = E_ALL & ~E_DEPRECATED & ~E_STRICT
log_errors = On
error_log = /var/log/php/error.log
```

```bash
# Reiniciar servicios
sudo systemctl restart apache2
sudo systemctl restart mysql
```

#### 14. Verificación Final

```bash
# Verificar que todo funciona
curl -I https://tu-dominio.com

# Verificar base de datos
mysql -u saro_user -p -e "USE sraro_a6; SHOW TABLES;"

# Verificar permisos
ls -la /var/www/html/sraro-avance6/

# Verificar logs
sudo tail -20 /var/log/apache2/sraro_error.log
```

#### Cambios Específicos para Linux/AWS

**1. Rutas de Archivos:**
- Las rutas en Windows usan `\` mientras que Linux usa `/`
- El código ya maneja esto correctamente con `DIRECTORY_SEPARATOR` o `/`
- Verificar que todas las rutas en `bootstrap.php` usen `/`

**2. Permisos de Archivos:**
```bash
# Asegurar permisos correctos
sudo chown -R www-data:www-data /var/www/html/sraro-avance6
sudo find /var/www/html/sraro-avance6 -type f -exec chmod 644 {} \;
sudo find /var/www/html/sraro-avance6 -type d -exec chmod 755 {} \;
sudo chmod 600 /var/www/html/sraro-avance6/.env
```

**3. Variables de Entorno:**
- En Linux, las variables de entorno se pueden configurar en `/etc/environment`
- O usar archivos `.env` específicos por entorno
- Asegurar que `APP_URL` use HTTPS en producción

**4. Configuración de MySQL:**
- Usuario `root` sin contraseña no es recomendado en producción
- Crear usuario específico con permisos limitados
- Configurar `innodb_buffer_pool_size` según la RAM disponible

**5. Configuración de PHP:**
- `php.ini` puede estar en `/etc/php/8.2/apache2/php.ini`
- Configurar `upload_tmp_dir` si es necesario
- Ajustar límites de memoria según el servidor

**6. Logs y Depuración:**
- Logs de PHP van a `/var/log/apache2/error.log`
- Configurar rotación de logs con `logrotate`
- Usar herramientas como `journalctl` para logs del sistema

**7. Diferencias de Comandos:**
```bash
# Windows (XAMPP)          # Linux (Apache)
# httpd.conf               /etc/apache2/apache2.conf
# php.ini                  /etc/php/8.2/apache2/php.ini
# C:\xampp\mysql\data      /var/lib/mysql
# net start apache2.4      sudo systemctl start apache2
```

**8. Configuración de CORS (si aplica):**
- Asegurar que `Access-Control-Allow-Origin` esté configurado correctamente
- Para producción, especificar dominios permitidos en lugar de `*`

**9. Optimizaciones de Rendimiento:**
```bash
# Habilitar compresión
sudo a2enmod deflate
sudo systemctl reload apache2

# Configurar cache de opcache
sudo nano /etc/php/8.2/apache2/conf.d/10-opcache.ini
```

**10. Monitoreo Continuo:**
```bash
# Instalar herramientas de monitoreo
sudo apt install -y monitoring-plugins

# Configurar alertas para:
# - Espacio en disco
# - Uso de CPU/Memoria
# - Conexiones a BD
# - Logs de errores
```

#### Checklist de Despliegue en Linux

- [ ] Servidor Ubuntu/Debian actualizado
- [ ] Apache instalado y configurado
- [ ] PHP 8.2+ con extensiones requeridas
- [ ] MySQL configurado con usuario dedicado
- [ ] Proyecto subido a `/var/www/html/sraro-avance6`
- [ ] `.env` configurado para producción
- [ ] Base de datos inicializada
- [ ] Permisos de archivos correctos
- [ ] Virtual Host configurado
- [ ] SSL configurado con Let's Encrypt
- [ ] Firewall configurado
- [ ] Backups automáticos configurados
- [ ] Monitoreo básico configurado
- [ ] Pruebas de funcionalidad completadas

#### Comandos Útiles para Mantenimiento

```bash
# Ver estado de servicios
sudo systemctl status apache2
sudo systemctl status mysql

# Reiniciar servicios
sudo systemctl restart apache2
sudo systemctl restart mysql

# Ver logs en tiempo real
sudo tail -f /var/log/apache2/sraro_error.log
sudo tail -f /var/log/mysql/error.log

# Backup manual
sudo /usr/local/bin/backup-sraro.sh

# Verificar sintaxis PHP
php -l /var/www/html/sraro-avance6/public/index.php

# Verificar conexiones activas
netstat -tlnp | grep :80
netstat -tlnp | grep :443
```

## Producción
- Cambia `APP_ENV=production`
- Deshabilita `APP_DEBUG`
- Configura permisos de archivos apropiados
- Usa HTTPS
- Backup regular de BD
- Configura monitoreo continuo
- Implementa logging centralizado
- Configura alertas para errores críticos

## Soporte
Para problemas, revisar logs de Apache/MySQL o ejecutar scripts de prueba.

---

## ⚠️ Notas Importantes para Migración Windows → Linux

**Antes de migrar a producción:**

1. **Probar en entorno Linux local primero:**
   ```bash
   # Usar Docker para testing
   docker run -p 8080:80 -v $(pwd):/var/www/html php:8.2-apache
   ```

2. **Verificar rutas absolutas:**
   - Reemplazar `C:\xampp\htdocs\` por `/var/www/html/`
   - Asegurar que `APP_ROOT` apunte correctamente

3. **Configurar variables de entorno:**
   - Copiar `.env` y ajustar valores para producción
   - Nunca subir `.env` a repositorios

4. **Probar funcionalidades críticas:**
   - Subida de archivos
   - Generación de PDFs
   - Conexión a base de datos
   - Envío de correos (si aplica)

5. **Configurar backups antes de ir a producción:**
   - Base de datos diaria
   - Archivos subidos semanalmente
   - Configuración del sistema

6. **Monitoreo inicial:**
   - Configurar logs de error
   - Monitorear uso de recursos
   - Configurar alertas básicas

**Comandos de verificación post-despliegue:**
```bash
# Verificar PHP
php -v

# Verificar MySQL
mysql -u saro_user -p -e "SELECT 1"

# Verificar Apache
curl -I http://localhost

# Verificar permisos
ls -la /var/www/html/sraro-avance6/
```
