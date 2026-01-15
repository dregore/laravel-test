# Use an official PHP image as the base
FROM php:8.4-fpm-alpine

# Install system dependencies and PHP extensions required by Laravel
RUN apk update && apk add --no-cache \
    git \
    curl \
    openssl \
    zip \
    unzip \
    mysql-client

RUN docker-php-ext-install pdo_mysql mysqli

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Set the working directory inside the container
WORKDIR /var/www/html

# Copy the application code into the container
COPY . .

# Install application dependencies
RUN composer install --no-scripts --no-dev

# Ensure proper permissions for storage and cache directories
RUN chmod -R 775 storage bootstrap/cache

# Expose port 8000 (Laravel's default serve port)
EXPOSE 8000

# Command to run the Laravel development server
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
