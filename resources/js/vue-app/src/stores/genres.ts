import {defineStore} from "pinia";
import {ref} from "vue";
import axios from "axios";

export type Genre = {
  id: number;
  name: string;
  total_count?: number;
}
export const useGenresStore = defineStore('genres', () => {
  const movieGenres = ref<Genre[]>([]);
  let movFetcher: Promise<Genre[]>|null = null;
  const getMovieGenres = async function() {
    if (movFetcher == null) {
      movFetcher = new Promise<Genre[]>(async res => {
        const resp = await axios.get('/api/movies/genres');
        movieGenres.value = resp.data;
        res(resp.data);
      })
    }
    return await movFetcher;
  };

  const tvGenres = ref<Genre[]>([]);
  let tvFetcher: Promise<Genre[]>|null = null;
  const getTvGenres = async function() {
    if (tvFetcher == null) {
      tvFetcher = new Promise<Genre[]>(async res => {
        const resp = await axios.get('/api/tv/genres');
        tvGenres.value = resp.data;
        res(resp.data);
      })
    }
    return await tvFetcher;
  };

  return {movieGenres, getMovieGenres, tvGenres, getTvGenres};
});
