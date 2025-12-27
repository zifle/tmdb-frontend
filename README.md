# TMDB frontend

This is a simple project to provide an alternative frontend for TMDB.

It integrates directly with TMDB to show the latest in movies and shows

## Installation

### Requirements
Before installing, make sure you have the following available;
 - PHP 8.4
 - Composer
 - NPM

### Setup
 - Clone the repo ```git clone https://github.com/zifle/tmdb-frontend```
 - Run ```composer setup``` to install dependencies
 - Edit the .env file to your preferences;
   - Set the proper `APP_URL` depending on how you plan to host the site
   - Set up the database properties, if you plan on using a database for session or cache

For local testing, you can use PHP's built-in webserver, by running ```php artisan serve```. Note that this should not be used in production.
