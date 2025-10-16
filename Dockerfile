FROM php:8.4-cli

RUN apt update && apt install git zip unzip -y
COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer
WORKDIR /usr/src/myapp
CMD [ "php", "./index.php" ]
