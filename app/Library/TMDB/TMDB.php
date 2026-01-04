<?php

namespace App\Library\TMDB;

use App\Library\TMDB\Types\TMDB_MEDIA_TYPE;
use Illuminate\Support\Facades\Cache;

class TMDB
{
    const int API_VERSION = 3;
    const string API_URL = 'https://api.themoviedb.org';

    protected string $access_token;

    protected \CurlHandle $curl_handler;

    const Types\TMDB_MEDIA_TYPE TYPE_MOVIE = Types\TMDB_MEDIA_TYPE::MOVIE;
    const Types\TMDB_MEDIA_TYPE TYPE_TV = Types\TMDB_MEDIA_TYPE::TV;

    public function discover(Types\TMDB_MEDIA_TYPE $type = Types\TMDB_MEDIA_TYPE::MOVIE): DiscoverRequest
    {
        // Return a DiscoverRequest to enable fluent query building of the request
        return new DiscoverRequest($this, $type);
    }

    public function media(int $id, Types\TMDB_MEDIA_TYPE $type = Types\TMDB_MEDIA_TYPE::MOVIE, $append = [])
    {
        $data = [];
        if (!empty($append)) {
            // Append extra properties to the response, rather than having to do separate requests for them
            // https://developer.themoviedb.org/docs/append-to-response
            $data['append_to_response'] = implode(',', $append);
        }
        return $this->callAPI(
            $type->value.'/'.$id,
            'GET',
            $data
        );
    }

    /**
     * @param TMDB_MEDIA_TYPE $type
     * @param string $dayWeek
     * @param string $language
     * @return array
     * @throws TMDBException
     */
    public function trending(Types\TMDB_MEDIA_TYPE $type = Types\TMDB_MEDIA_TYPE::MOVIE, string $dayWeek = 'day', string $language = 'en-US'): array
    {
        return $this->callAPI('trending/'.$type->value.'/'.$dayWeek, 'GET', ['language' => $language]);
    }

    public function getDetails(): array
    {
        return Cache::remember('TMDB_details', now()->addWeek(), function() {
            return $this->configuration(Types\TMDB_CONFIGURATION::DETAILS);
        });
    }

    public function getGenres(Types\TMDB_MEDIA_TYPE $type = Types\TMDB_MEDIA_TYPE::MOVIE): array
    {
        return Cache::remember('TMDB_genres_'.$type->value, now()->addWeek(), function() use($type) {
            return $this->callAPI('genre/'.$type->value.'/list')['genres'];
        });
    }


    /**
     * @throws TMDBException
     */
    public function configuration(Types\TMDB_CONFIGURATION $config_type): array
    {
        if ($config_type->value === 'details') {
            $config_type = '';
        } else {
            $config_type = '/'.$config_type->value;
        }
        return $this->callAPI('configuration'.$config_type, 'POST');
    }

    /**
     * @throws TMDBException|\Exception
     */
    public function callAPI($api, $method = 'GET', ?array $data = null, ?int $version = self::API_VERSION): array
    {
        // If we've been throttled, force a wait (this is not exactly a pretty solution, and possibly a little overkill,
        // but it's a quick fix to make sure we get a chance at a successful request)
        // todo implement a better throttle handling
        if (Cache::has('TMDB_THROTTLED')) {
            sleep(2);
        }
        $ch = $this->getCurlHandler();

        $url = self::API_URL .'/'. $version .'/'. $api;
        curl_setopt($ch, CURLOPT_URL, $url);

        if (!empty($data)) {
            switch ($method) {
                case 'GET':
                    $query = http_build_query($data);
                    curl_setopt($ch, CURLOPT_URL, $url.'?'.$query);
                    break;
                case 'POST':
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
                    break;
            }
        }
        $response = curl_exec($ch);

        $err = curl_error($ch);
        if (!empty($err)) {
            $errno = curl_errno($ch);
            if ($errno !== CURLE_OK) {
                $curlErr = curl_strerror($errno);
                throw new \Exception('cURL err: '.$curlErr, $errno);
            }
            $httpCode = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
            if ($httpCode == 429) {
                Cache::set('TMDB_THROTTLED', 1, now()->addSecond());
            }
            throw new TMDBException($err, $httpCode);
        }

        return json_decode($response, true);
    }

    public function getAccessToken(): string
    {
        if (empty($this->access_token)) {
            $this->access_token = config('services.tmdb.access_token');
        }
        return $this->access_token;
    }

    protected function getCurlHandler()
    {
        // We reuse the curl handler for multiple api calls if possible, as it's slightly more performant
        if (empty($this->curl_handler)) {
            $ch = curl_init();
            if ($ch === false) {
                throw new \Exception('failed to initialize the cURL handler');
            }
            $this->curl_handler = $ch;
            curl_setopt($this->curl_handler, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer '.$this->getAccessToken(),
                'Accept: application/json'
            ]);
            curl_setopt($this->curl_handler, CURLOPT_RETURNTRANSFER, 1);
        }
        return $this->curl_handler;
    }
}
