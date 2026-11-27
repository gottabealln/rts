FROM php:8.2-apache

# Install PDO MySQL extension and enable Apache rewrite/headers modules
RUN docker-php-ext-install pdo pdo_mysql \
    && a2enmod rewrite headers

# Set working directory to Apache document root
WORKDIR /var/www/html

# Copy site files
COPY . /var/www/html/

# Restrict direct web access to internal config/database/includes directories
RUN printf '<Directory /var/www/html>\n\
    Options -Indexes +FollowSymLinks\n\
    AllowOverride All\n\
    Require all granted\n\
</Directory>\n\
<DirectoryMatch "^/var/www/html/(config|database|includes)">\n\
    Require all denied\n\
</DirectoryMatch>\n' > /etc/apache2/conf-available/rts-security.conf \
    && a2enconf rts-security

# Ensure proper permissions
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80

# Bind Apache dynamically to Render's $PORT at runtime (defaults to 80 locally)
CMD ["sh", "-c", "PORT=${PORT:-80}; sed -i \"s/Listen 80/Listen ${PORT}/g\" /etc/apache2/ports.conf && sed -i \"s/<VirtualHost \\*:80>/<VirtualHost *:${PORT}>/g\" /etc/apache2/sites-available/000-default.conf && exec apache2-foreground"]
