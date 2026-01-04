<?php

namespace App\Library\TMDB;

use App\Library\TMDB\Types\SortBy;
use Illuminate\Support\Str;

/**
 * @method language(string $language): static
 * @method page(int $page): static
 * @method primaryReleaseYear(int $year): static
 * @method year(int $year): static
 *
 * @see https://developer.themoviedb.org/reference/discover-movie for the full compatible filtering options
 */
class DiscoverRequest
{
    public string $path = 'discover/';

    protected array $filters = [];

    protected array $available_filters = [
        'language',
        'page',
        'primary_release_year',
        'year',
    ];

    public function __construct(
        public TMDB $tmdb,
        public Types\TMDB_MEDIA_TYPE $type
    ){
        $this->path .= $type->value;
    }

    /**
     * @param SortBy $sort
     * @param string{'asc'|'desc'} $direction
     * @return $this
     */
    public function sortBy(Types\SortBy $sort, string $direction): static
    {
        $direction = $direction == 'desc' ? 'desc' : 'asc'; // Make sure we have a valid value
        $this->filters['sort_by'] = $sort->value.'.'.$direction;
        return $this;
    }

    public function primaryReleaseDate(Types\LteGte $ltegte, string $date): static
    {
        $this->filters['primary_release_date.'.$ltegte->value] = $date;
        return $this;
    }

    public function releaseDate(Types\LteGte $ltegte, string $date): static
    {
        $this->filters['release_date.'.$ltegte->value] = $date;
        return $this;
    }

    public function voteAverage(Types\LteGte $ltegte, float $rating): static
    {
        $this->filters['vote_average.'.$ltegte->value] = $rating;
        return $this;
    }

    public function voteCount(Types\LteGte $ltegte, float $count): static
    {
        $this->filters['vote_count.'.$ltegte->value] = $count;
        return $this;
    }

    public function withGenres(array $genres, $and = true): static
    {
        // TMDB uses comma separator for AND, and pipe for OR queries
        $this->filters['with_genres'] = implode($and ? ',' : '|', $genres);
        return $this;
    }

    public function withKeywords(array $keywords, $and = true): static
    {
        // TMDB uses comma separator for AND, and pipe for OR queries
        $this->filters['with_keywords'] = implode($and ? ',' : '|', $keywords);
        return $this;
    }

    public function withRuntime(Types\LteGte $ltegte, int $minutes): static
    {
        $this->filters['with_runtime.'.$ltegte->value] = $minutes;
        return $this;
    }

    public function __call($name, $args): static
    {
        $name = Str::snake($name);
        if (!in_array($name, $this->available_filters)) {
            // todo Throw error
            return $this;
        }
        if (empty($args)) {
            // todo Throw error
            return $this;
        }
        $this->filters[$name] = $args[0];
        return $this;
    }

    public function language(string $language): static
    {
        $this->filters['language'] = $language;
        return $this;
    }

    public function page(int $page): static
    {
        $this->filters['page'] = $page;
        return $this;
    }

    public function getFilters(): array
    {
        return $this->filters;
    }

    /**
     * @throws TMDBException
     */
    public function exec(): array
    {
        // todo return pagination object (if necessary?)
        $page = $this->tmdb->callAPI($this->path, 'GET', $this->getFilters());
        return $page;
    }
}


