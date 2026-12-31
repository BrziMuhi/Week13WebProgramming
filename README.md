# Country Atlas

Choose one of six countries to see its capital, region and income group.
The page calls /api/country.php?code=BIH. PHP requests the World Bank
country API and extracts the four display fields. No API key is required.

## Run locally

With PHP 8.3 and Composer, run:

    composer install
    vendor/bin/phpunit
    php -S localhost:18383 -t public

Open http://localhost:18383/. Tests use hand-built responses and work offline.

## Deployment

GitHub Actions checks PHP syntax and runs PHPUnit on pushes to main and pull requests.
Use the Dockerfile on Render with main and After CI Checks Pass.
Compare /api/health.php with the latest passing commit before and after a failing test.

Public repository, CI badge, live URL and failed run link are pending publication.
