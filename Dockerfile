FROM php:8.2-apache

# Install composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html

# Copy application files
COPY . .

# Install dependencies
RUN composer install --no-dev --optimize-autoloader

# Set permissions for log file
RUN touch error.log && chmod 777 error.log

# Expose port 7860 (Hugging Face default)
EXPOSE 7860

# Configure Apache to listen on 7860
RUN sed -i 's/80/7860/g' /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf