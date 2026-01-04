<?php

namespace App\Http\Controllers;

use App\Library\TMDB\Types\TMDB_MEDIA_TYPE;

class TvController extends MediaController
{
    public TMDB_MEDIA_TYPE $mediaType = TMDB_MEDIA_TYPE::TV;
}
