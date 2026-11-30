FROM php:8.2-apache

# Instalar Python 3, pip y extensiones de PHP para conectarse a MySQL
RUN apt-get update && apt-get install -y --no-install-recommends \
    python3 \
    python3-pip \
    python3-venv \
    default-mysql-client \
    && docker-php-ext-install pdo pdo_mysql mysqli \
    && rm -rf /var/lib/apt/lists/*

# Instalar librerías de Python necesarias para analizar el diario
COPY python-ml/requirements.txt /tmp/requirements.txt
RUN pip3 install --no-cache-dir --break-system-packages -r /tmp/requirements.txt

# Copiar todo el proyecto al servidor web Apache
COPY . /var/www/html/

# Ajustar permisos y arrancar Apache usando el puerto que asigne Railway ($PORT)
RUN chown -R www-data:www-data /var/www/html

CMD sh -c "sed -i \"s/80/\${PORT:-80}/g\" /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf && apache2-foreground"