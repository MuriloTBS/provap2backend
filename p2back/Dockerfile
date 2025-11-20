# Usa a imagem oficial do PHP com Apache
FROM php:8.3-apache

# Instala dependências do sistema (Zip, Git, Curl, etc.)
RUN apt-get update && apt-get install -y \
    libzip-dev \
    zip \
    unzip \
    git \
    curl

# Instala extensões do PHP necessárias para o Laravel (MySQL e Zip)
RUN docker-php-ext-install pdo_mysql zip

# Habilita o módulo de reescrita do Apache (Obrigatório para rotas Laravel)
RUN a2enmod rewrite

# Configura a pasta raiz do Apache para a pasta 'public' do Laravel
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf

# Instala o Composer (Gerenciador de pacotes)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Define o diretório de trabalho
WORKDIR /var/www/html

# Comando padrão para iniciar o Apache
CMD ["apache2-foreground"]