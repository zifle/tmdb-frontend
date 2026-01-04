<script setup lang="ts">
import Top5 from "@/components/top5.vue";
import {useGenresStore} from "@/stores/genres.ts";
import {computed, onMounted} from "vue";
import GenreList from "@/components/GenreList.vue";

const genres = useGenresStore();

onMounted(() => {
  genres.getTvGenres();
  genres.getMovieGenres();
})

// Only show these specific genres, out of the available - This can easily be omitted if all genres are desired
const showMovieGenres = [
  'Action', 'Comedy', 'Thriller', 'War', 'Romance', 'Drama', 'Crime', 'Documentary', 'Horror'
];
const movieGenres = computed(() => genres.movieGenres.filter(genre => showMovieGenres.includes(genre.name)));
const showTvGenres = [
  'Action & Adventure', 'Comedy', 'Thriller', 'War & Politics', 'Romance', 'Drama', 'Crime', 'Documentary', 'Horror'
];
const tvGenres = computed(() => genres.tvGenres.filter(genre => showTvGenres.includes(genre.name)));
</script>

<template>
  <main>
    <div class="row">
      <div class="col-lg-3">
        <div class="card ms-2 p-2">
          <h5>Movies</h5>
          <genre-list :genres="movieGenres" />
          <h5>TV Shows</h5>
          <genre-list :genres="tvGenres" />
        </div>
      </div>
      <div class="col-lg-9">
        <top5 type="movies" class="mb-4" />
        <top5 type="tv" />
      </div>
    </div>
  </main>
</template>
