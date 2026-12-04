# Dockerfile untuk project gudang (Laravel 12 + MySQL + dompdf + PhpSpreadsheet)
# Referensi struktur: 01.API-UJIKOM
FROM php:8.3-cli

# Extension yang dibutuhkan:
#  - pdo_mysql : koneksi MySQL
#  - mbstring  : wajib Laravel
#  - gd        : dompdf (render gambar/QR di PDF) + PhpSpreadsheet (chart/image)
#  - zip       : composer + PhpSpreadsheet
#  - bcmath    : perhitungan presisi
#  - intl      : format angka/tanggal
#  - xml       : PhpSpreadsheet (XML-based .xlsx)
RUN apt-get update && apt-get install -y \
        libzip-dev libpng-dev libjpeg-dev libfreetype6-dev libonig-dev \
        libicu-dev libxml2-dev \
        zip unzip git curl \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_mysql mbstring zip gd bcmath intl

# Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Direktori kerja
WORKDIR /var/www

# Jalankan container sebagai user non-root (bukan root)
RUN groupadd --gid 1000 appgroup \
    && useradd --uid 1000 --gid appgroup --create-home --shell /bin/bash appuser \
    && chown -R appuser:appgroup /var/www
USER appuser