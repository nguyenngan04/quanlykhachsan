# 1. Chọn hệ điều hành nhỏ gọn đã cài sẵn PHP và Apache
FROM php:8.1-apache

# 2. Cài đặt driver để PHP có thể nói chuyện được với Database (MySQL)
RUN docker-php-ext-install mysqli pdo pdo_mysql

# 3. Copy toàn bộ các file trong ảnh của bạn vào trong server ảo
COPY . /var/www/html/

# 4. Cấp quyền để server có thể đọc/ghi file nếu cần
RUN chown -R www-data:www-data /var/www/html/

# 5. Mở cổng 80 để mọi người có thể truy cập web của bạn
EXPOSE 80