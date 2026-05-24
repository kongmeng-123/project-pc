FROM php:8.2-apache
# ติดตั้งทั้ง mysqli และ pdo_mysql เพื่อกันเหนียวครับ
RUN docker-php-ext-install mysqli pdo pdo_mysql && docker-php-ext-enable mysqli pdo_mysql
# บรรทัด COPY ไม่จำเป็นต้องมีถ้าใช้ volumes ใน compose แต่ใส่ไว้ก็ไม่เสียหายครับ
COPY . /var/www/html/