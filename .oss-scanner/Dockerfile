# Build for the OSS Scanner (https://github.com/anthropics/oss-scanner), with the repository root as context.
# Dockerfile.dockerignore, next to this file, replaces the root .dockerignore, which leaves out .git, phpunit.xml.dist
# and behat.dist.php.
# It mirrors the PHP 8.5 and Symfony 8.1 job of .github/workflows/ci_e2e-mariadb.yaml, as SyliusLabs/BuildTestAppAction
# prepares it: Flex restricts the Symfony version, DoctrineBundle 3 is required, `composer install` resolves the
# dependencies (there is no lock file), the Encore manifests are empty, the migrations build the database, and the
# default fixtures fill it once the tests have run. The PHP extensions are those of the action, and the php.ini is the
# production one that setup-php starts from.
# The tests of the packages run with the same vendor/, through package_bootstrap.php. As the packages workflow does for
# ApiBundle, api-platform/test is added and the schema of its test application is created.
# MariaDB comes from Debian (11.8, where the CI runs 11.4) and lives in the image: `service mariadb start` starts it.
# innodb_snapshot_isolation is off, as before 11.6, so the concurrent checkouts of the tests behave as in the CI.
# The checkout stays clean: composer.json and symfony.lock are restored after the install, Git ignores the
# config/reference.php that Symfony writes in the test applications of the packages, and the SQLite database that the
# tests of AddressingBundle rewrite is marked skip-worktree.
# The scan runs without network access: every dependency is installed here.
FROM php:8.5-cli-trixie

ENV APP_ENV=test_cached \
    COMPOSER_ALLOW_SUPERUSER=1 \
    COMPOSER_NO_INTERACTION=1 \
    DATABASE_URL="mysql://sylius:sylius@127.0.0.1/sylius?serverVersion=11.8.0-MariaDB" \
    TEST_SYLIUS_STATE_MACHINE_ADAPTER=symfony_workflow \
    TEST_SYLIUS_USE_LEGACY_GRID_CONFIG=false

RUN apt-get update \
    && apt-get install -y --no-install-recommends ca-certificates git unzip mariadb-server \
    && rm -rf /var/lib/apt/lists/* \
    && printf '%s\n' '[mariadbd]' 'innodb_snapshot_isolation = OFF' > /etc/mysql/mariadb.conf.d/99-ci.cnf

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY --from=mlocati/php-extension-installer:2 /usr/bin/install-php-extensions /usr/local/bin/

RUN install-php-extensions exif gd intl pdo_mysql pdo_pgsql zip \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && printf '%s\n' date.timezone=UTC memory_limit=-1 > "$PHP_INI_DIR/conf.d/zz-ci.ini"

COPY . /src
WORKDIR /src

RUN test -f phpunit.xml.dist -a -d .git || { echo "the root .dockerignore was applied: build with BuildKit"; exit 1; }

RUN for d in admin shop app/admin app/shop; do mkdir -p "public/build/$d" && echo '{}' > "public/build/$d/manifest.json"; done \
    && composer global config --no-plugins allow-plugins.symfony/flex true \
    && composer global require --no-progress --no-scripts --no-plugins "symfony/flex:^2.4" \
    && composer config extra.symfony.require "~8.1.0" \
    && composer require --no-update --no-scripts "doctrine/doctrine-bundle:^3.0" \
    && composer require --dev --no-update --no-scripts "api-platform/test:^5.0" \
    && composer install --no-progress \
    && git checkout -- composer.json symfony.lock \
    && composer clear-cache \
    && echo '**/config/reference.php' >> .git/info/exclude \
    && git update-index --skip-worktree src/Sylius/Bundle/AddressingBundle/test/var/db.sql

RUN cd src/Sylius/Bundle/ApiBundle \
    && for d in admin shop; do mkdir -p "tests/Application/public/build/$d" && echo '{}' > "tests/Application/public/build/$d/manifest.json"; done \
    && ln -s /src/vendor vendor \
    && env -u APP_ENV -u DATABASE_URL php -d auto_prepend_file=/src/.oss-scanner/package_bootstrap.php \
        tests/Application/bin/console doctrine:schema:update --force \
    && rm vendor

RUN for c in src/Sylius/*/*/phpunit.xml.dist; do \
        (cd "${c%/*}" && env -u APP_ENV -u DATABASE_URL /src/vendor/bin/phpunit --no-progress --do-not-cache-result \
            --bootstrap /src/.oss-scanner/package_bootstrap.php) || echo "WARNING: PHPUnit reported failures in ${c%/*}"; \
    done

RUN service mariadb start \
    && mariadb -e "CREATE USER 'sylius'@'localhost' IDENTIFIED BY 'sylius'; \
        CREATE USER 'sylius'@'127.0.0.1' IDENTIFIED BY 'sylius'; \
        GRANT ALL ON *.* TO 'sylius'@'localhost', 'sylius'@'127.0.0.1';" \
    && bin/console doctrine:database:create --if-not-exists \
    && bin/console doctrine:migrations:migrate -n \
    && bin/console assets:install public \
    && bin/console cache:warmup \
    && { vendor/bin/phpunit --testsuite all --no-progress || echo "WARNING: PHPUnit reported failures"; } \
    && bin/console sylius:fixtures:load -n \
    && service mariadb stop \
    && git status --short
