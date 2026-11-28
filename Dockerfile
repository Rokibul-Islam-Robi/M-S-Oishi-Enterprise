FROM dunglas/frankenphp:1-php8.2-alpine

# Install ca-certificates and PHP extensions
RUN apk add --no-cache ca-certificates && update-ca-certificates
RUN install-php-extensions pdo_mysql gd intl zip opcache

# Set working directory
WORKDIR /app

# Copy application code
COPY . /app

# Set proper permissions
RUN chmod -R 755 /app

# Vercel supplies dynamic PORT env variable
ENV PORT=80
EXPOSE 80

CMD ["frankenphp", "run", "--config", "/app/Caddyfile"]
