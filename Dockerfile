FROM php:8.2-cli
RUN docker-php-ext-install mysqli
WORKDIR /app
COPY . /app
# Railway define $PORT automáticamente
CMD php -S 0.0.0.0:${PORT:-8080} -t /app
