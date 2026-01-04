<?php

namespace App\Library\TMDB\Types;

enum TMDB_CONFIGURATION: string
{
    case DETAILS = 'details';
    case COUNTRIES = 'countries';
    case JOBS = 'jobs';
    case LANGUAGES = 'languages';
    case PRIMARY_TRANSLATIONS = 'primary_translations';
    case TIMEZONES = 'timezones';
}
