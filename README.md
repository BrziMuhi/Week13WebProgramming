# Country Atlas

[![CI](https://github.com/BrziMuhi/Week13WebProgramming/actions/workflows/ci.yml/badge.svg)](https://github.com/BrziMuhi/Week13WebProgramming/actions/workflows/ci.yml)

[Open Country Atlas](https://week13webprogramming.onrender.com/) · [Check the live commit](https://week13webprogramming.onrender.com/api/health.php)

Choose one of six countries to see its capital, region and income group.
The browser calls the PHP endpoint [country.php](https://week13webprogramming.onrender.com/api/country.php?code=BIH), which fetches and summarizes data from the World Bank API.

## Run locally

With PHP 8.3 and Composer, run the following commands from the repository root.

    composer install
    php vendor/bin/phpunit
    php -S localhost:18383 -t public

Open http://localhost:18383/. The three offline tests cover a complete response, a missing capital and an empty result.

## Deployment

GitHub Actions installs dependencies, checks PHP syntax and runs PHPUnit on pushes to main and on pull requests. Render builds the Dockerfile from main with Auto-Deploy set to **After CI Checks Pass**.

## Red run (not deployed)

[Failed GitHub Actions run for 0277179](https://github.com/BrziMuhi/Week13WebProgramming/actions/runs/52986358599)

The test deliberately expected `Missing` for a missing capital. The function returned `Unknown`, so PHPUnit failed. The health endpoint still reported `dedede3` after the failure. Restoring the expected value to `Unknown` fixes the test.
