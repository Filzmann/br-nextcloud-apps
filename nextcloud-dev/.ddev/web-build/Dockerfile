# Lokale DDEV-Instanz: zusaetzliches PHP-Modul gmp (Setup-Check PhpModules).
# ddev-webimage installiert PHP ueber sury-Pakete; dessen Signaturschluessel ist
# abgelaufen, daher apt mit AllowInsecureRepositories/--allow-unauthenticated.
# force-confdef/confold vermeidet dpkg-Conffile-Prompts im Docker-Build.
ARG BASE_IMAGE
FROM $BASE_IMAGE
ARG DDEV_PHP_VERSION
ENV DEBIAN_FRONTEND=noninteractive
RUN apt-get update -o Acquire::AllowInsecureRepositories=true \
    && apt-get install -y --allow-unauthenticated --no-install-recommends \
       -o Dpkg::Options::=--force-confdef -o Dpkg::Options::=--force-confold \
       "php${DDEV_PHP_VERSION}-gmp" \
    && rm -rf /var/lib/apt/lists/*
