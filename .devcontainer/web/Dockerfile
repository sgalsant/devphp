FROM httpd:2.4-alpine

# Copiamos el vhost a conf/extra
COPY vhost.conf /usr/local/apache2/conf/extra/php-fpm.conf

# Añadimos el Include con saltos de línea REALES
RUN printf "\n# Include PHP-FPM proxy vhost\nInclude conf/extra/php-fpm.conf\n" >> /usr/local/apache2/conf/httpd.conf

