FROM php:8.1-apache

RUN a2enmod rewrite

RUN apt-get update && apt-get install -y libsqlite3-dev && rm -rf /var/lib/apt/lists/*
RUN docker-php-ext-install pdo pdo_sqlite

COPY apache.conf /etc/apache2/sites-available/000-default.conf

RUN mkdir -p /var/www/data /var/www/html/uploads /var/www/html/logs

COPY src/ /var/www/html/

# The flag — only root can read, but www-data can cat via RCE after shell upload
RUN echo 'CTF{jwt_w34k_s3cr3t_4nd_php_rce_ch41n}' > /flag.txt \
    && chown root:root /flag.txt \
    && chmod 644 /flag.txt

RUN chown -R www-data:www-data /var/www/html/uploads \
    && chown -R www-data:www-data /var/www/html/logs \
    && chown -R www-data:www-data /var/www/data

EXPOSE 80

CMD ["apache2-foreground"]
