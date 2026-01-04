import {defineStore} from "pinia";
import {ref} from "vue";
import type {Movie} from "@/stores/types.ts";
import axios from "axios";
import {computed} from "vue";

export interface Media {
  id: number;
  backdrop_path: string;
  genres: {id: number, name: string}[];
  original_language: string;
  overview: string;
  poster_path: string;
  production_companies: {
    id: number;
    logo_path: string;
    name: string;
    origin_country: string;
  }[];
  vote_average: number;
  vote_count: number;

  videos?: Video[];
  credits?: {
    cast: Person & {
      order: number;
      character: string;
    }[];
    crew: Person & {
      department: string;
      job: string;
    }[];
  };

  _media_type: string;
}
export interface Movie extends Media {
  original_title: string;
  release_date: string;
  revenue: number;
  runtime: number;
  title: string;
}
export interface Tv extends Media {
  original_name: string;
  created_by: {
    id: number;
    credit_id: string;
    name: string;
    profile_path: string;
  }[];
  first_air_date: string;
  last_air_date: string;
  in_production: boolean;
  episode_run_time: number[];
}
export interface Video {
  id: string;
  iso_639_1: string;
  iso_3166_1: string;
  name: string;
  key: string;
  site: string;
  size: number;
  type: string;
  official: boolean;
  published_at: string;
}

export interface Person {
  id: number;
  gender: number;
  known_for_department: string;
  name: string;
  original_name: string;
  profile_path: string;
}
export const useMediaStore = defineStore('media', () => {
  const movies = ref<{[key: number]: Movie}>({});

  const getMovies = computed(() => {
    return movies.value;
  });
  async function fetchMovie(id: number) {
    const res = await axios.get(`/api/movies/${id}`);
    movies.value[id] = res.data;
  }

  const tv = ref<{[key: number]: Tv}>({});
  const getTv = computed(() => {
    return tv.value;
  })
  async function fetchTv(id: number) {
    const res = await axios.get(`/api/tv/${id}`);
    tv.value[id] = res.data;
  }

  return {
    movies,
    tv,
    getMovies,
    getTv,
    fetchMovie,
    fetchTv
  }
});
