<script setup lang="ts">
import {computed, onMounted, useTemplateRef} from "vue";
import {type Movie, useMediaStore} from "@/stores/media.ts";
import {useRoute} from "vue-router";
import {useConfigurationStore} from "@/stores/configuration.ts";

const config = useConfigurationStore();
const mediaStore = useMediaStore();
const route = useRoute();

const movie = computed<Movie | null>(() => {
  return mediaStore.getMovies[route.params.id];
});
onMounted(() => {
  config.getDetails();
  mediaStore.fetchMovie(route.params.id);
});

const loading = computed(() => {
  return !movie.value || !config.details;
})

const backdropImage = useTemplateRef('backdrop-image');
const backdropImageUrl = computed(() => {
  if (!loading.value) {
    const cardWidth = document.body.clientWidth;
    const baseUrl = config.details?.images.secure_base_url;
    // find an appropriate size for the poster - it should be at minimum the width of the card
    let size = 'original';
    for (let i=config.details?.images.backdrop_sizes.length - 1; i >= 0; i--) {
      const s = config.details?.images.backdrop_sizes[i];
      if (s.substring(1) <= cardWidth) break;
      size = s;
    }
    return `${baseUrl}${size}${movie.value.backdrop_path}`;
  }
  return '';
})

const backdropPlaceholder = useTemplateRef('backdrop-placeholder');
function showBackdropImg() {
  backdropPlaceholder.value.classList.add('d-none');
  backdropImage.value.classList.remove('d-none');
}
</script>

<template>
  <main>
    <div class="row placeholder-glow">
      <span ref="backdrop-placeholder" class="backdrop-image placeholder col-12"></span>
      <img :src="backdropImageUrl" ref="backdrop-image" alt="backdrop" class="backdrop-image d-none" @load="showBackdropImg">
      <h2 :aria-hidden="loading">
        <span v-if="loading" class="placeholder col-4"></span>
        <template v-else>{{ movie.title }}</template>
      </h2>
    </div>
  </main>
</template>

<style scoped>
.backdrop-image {
  /* The backdrop images are always 16:9, so set the size accordingly for our placeholder */
  width: 100vw;
  height: 56.25vw;
}
</style>
