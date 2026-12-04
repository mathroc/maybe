FROM php:8.6

COPY dev.sh /tmp/library-scripts/

USER root

ARG USERNAME=dev
ARG USER_UID=1000
ARG USER_GID=${USER_UID}

RUN groupadd --gid ${USER_GID} ${USERNAME} && \
    useradd -s /bin/bash --uid ${USER_UID} --gid ${USERNAME} -m ${USERNAME}

COPY --from=composer:2.11 /usr/bin/composer /usr/bin/composer

RUN apt-get update && export DEBIAN_FRONTEND=noninteractive && \
    bash /tmp/library-scripts/dev.sh "${USERNAME}"

RUN export DEBIAN_FRONTEND=noninteractive && apt-get update && \
    apt-get install -y libzip-dev && \
    docker-php-ext-install zip

# xdebug >= 3.6 is required for PHP 8.6 (pecl is no longer shipped in the php image)
# renovate: datasource=github-tags depName=xdebug/xdebug versioning=pep440
ARG XDEBUG_VERSION=3.6.0alpha1
RUN docker-php-source extract && \
    mkdir /usr/src/php/ext/xdebug && \
    curl -fsSL https://github.com/xdebug/xdebug/archive/refs/tags/${XDEBUG_VERSION}.tar.gz | tar xz --strip-components=1 -C /usr/src/php/ext/xdebug && \
    docker-php-ext-install xdebug && \
    docker-php-source delete

# renovate: datasource=github-releases depName=phpDocumentor/phpDocumentor extractVersion=^v(?<version>.*)$
ARG PHPDOCUMENTOR_VERSION=3.10.0
RUN curl -fsSLo /usr/bin/phpdoc https://github.com/phpDocumentor/phpDocumentor/releases/download/v${PHPDOCUMENTOR_VERSION}/phpDocumentor.phar && chmod +x /usr/bin/phpdoc

RUN mkdir /app && chown ${USERNAME}: /app

WORKDIR /app

USER ${USERNAME}
