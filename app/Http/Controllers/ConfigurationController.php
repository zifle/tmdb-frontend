<?php

namespace App\Http\Controllers;

use App\Library\TMDB\TMDB;
use Illuminate\Http\Request;

class ConfigurationController extends Controller
{
    public function getDetails()
    {
        return new TMDB()->getDetails();
    }

}
