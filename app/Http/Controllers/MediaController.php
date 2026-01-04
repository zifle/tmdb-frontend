<?php

namespace App\Http\Controllers;

use App\Library\TMDB\TMDB;
use App\Library\TMDB\Types\TMDB_MEDIA_TYPE;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

abstract class MediaController extends Controller
{
    public TMDB_MEDIA_TYPE $mediaType;

    public function top5()
    {
        $preferred_lang = request()->getPreferredLanguage();
        if (empty($preferred_lang)) {
            $preferred_lang = 'en_US';
        }

        // Cache the daily top-5, so we don't have to fetch it on every page load
        return Cache::remember('TMDB_top5_'.$this->mediaType->value.'_'.$preferred_lang, now()->endOfDay(), function() use ($preferred_lang) {
            $tmdb = new TMDB();
            $page = $tmdb->trending($this->mediaType, 'day', $preferred_lang);
            if (!isset($page['results'])) {
                Log::debug('Trending results not found', [
                    'page' => $page,
                ]);
                throw new \Exception('Trending results not found');
            }
            $page['results'] = array_slice($page['results'], 0, 5);
            foreach ($page['results'] as &$media) {
                if (!isset($media['title'], $media['original_title']) && isset($media['name'], $media['original_name'])) {
                    $media['title'] = $media['name'];
                    $media['original_title'] = $media['original_name'];
                    unset($media['name'], $media['original_name']);
                }
                $media['_media_type'] = $this->mediaType->value;
            }
            return $page;
        });
    }

    public function getGenres()
    {
        $genres = new TMDB()->getGenres($this->mediaType);

        // Fetch media count for each of the genres - we use caching to make sure that the slow load-time is generally not an issue
        foreach ($genres as &$genre) {
            $genre['total_count'] = Cache::remember('TMDB_genre_count_'.$this->mediaType->value.'_'.$genre['id'], now()->endOfDay(), function() use ($genre) {
                $page = new TMDB()->discover($this->mediaType)
                    ->withGenres([$genre['id']])
                    ->exec();
                if (!isset($page['total_results'])) {
                    Log::debug('Genre count not found', [
                        'page' => $page,
                        'media_type' => $this->mediaType->value,
                        'genre' => $genre['id'].'_'.$genre['name'],
                    ]);
                    throw new \Exception('Genre count not found');
                }
                return $page['total_results'];
            });
        }
        return $genres;
    }

    public function show($id)
    {
        // Fetch the specific media, and also eager-load extra properties
        $tmdb = new TMDB();
        return $tmdb->media($id, $this->mediaType, [
            'videos',
            'credits'
        ]);
    }
}
