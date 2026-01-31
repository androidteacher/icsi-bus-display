FROM php:7.4-apache

# Install MariaDB (MySQL) server and PHP PDO extensions
RUN apt-get update && apt-get install -y mariadb-server \
    && docker-php-ext-install pdo pdo_mysql \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Copy the application source code to the web root
COPY bus/ /var/www/html/

# Copy the entrypoint script
COPY entrypoint.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/entrypoint.sh

# Expose port 80
EXPOSE 80

# Use the entrypoint script to start services
CMD ["entrypoint.sh"]
