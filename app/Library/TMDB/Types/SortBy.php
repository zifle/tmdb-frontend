<?php

namespace App\Library\TMDB\Types;

enum SortBy: string {
    case OriginalTitle = 'original_title';
    case Popularity = 'popularity';
    case Revenue = 'revenue';
    case PrimaryReleaseDate = 'primary_release_date';
    case Title = 'title';
    case VoteAverage = 'vote_average';
    case VoteCount = 'vote_count';
}
