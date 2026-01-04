# TMDB frontend

This is a simple project to provide an alternative frontend for TMDB.

It integrates directly with TMDB to show the latest in movies and shows

## Installation

### Requirements
Before installing, make sure you have the following available;
 - PHP ^8.4 with Composer
 - Node.js ^22 and NPM

The site is set up (for now) to not require a database, but that could change in the future,
especially for smaller things such as jobs management. The aim is to keep local database usage
to a minimum, so SQLite should be sufficient if a database is ever required.

### Setup
 - Clone the repo ```git clone https://github.com/zifle/tmdb-frontend```
 - Run ```composer setup``` to install dependencies
 - Edit the .env file to your preferences;
   - Set the proper `APP_URL` depending on how you plan to host the site
   - Set your TMDB API key and read access token in the `TMDB_API` and `TMDB_ACCESS_TOKEN` properties, respectively. Find them here: https://www.themoviedb.org/settings/api
   - Set up the database properties, if you plan on using a database for session or cache

For local testing, start the webserver by running ```composer dev```. Note that this should not be used in production.
