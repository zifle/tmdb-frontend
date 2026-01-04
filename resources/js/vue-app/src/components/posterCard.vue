<script setup lang="ts">
import Score from "@/components/score.vue";
import {computed, useTemplateRef} from "vue";
import {useConfigurationStore} from "@/stores/configuration.ts";
import type {Media} from "@/stores/media.ts";

const config = useConfigurationStore();

const props = defineProps<{
  loading: boolean;
  media?: Media;
  type: string;
}>();


const mediaCards = useTemplateRef('media-card');

const cardPosterUrl = computed<string>(() => {
  if (!props.loading) {
    const cardWidth = mediaCards.value.clientWidth;
    const baseUrl = config.details?.images.secure_base_url;
    // Find an appropriate size for the poster - it should be at minimum the width of the card.
    // It's worth noting that this does not scale dynamically with window resizing, but this could
    // be added with an event listener.
    let size = 'w92';
    for (size of config.details?.images.poster_sizes ?? []) {
      if (size.substring(1) >= cardWidth) break;
    }
    return `${baseUrl}${size}${props.media?.poster_path}`;
  }
  return '';
});

const routeName = computed(() => {
  return props.type == 'movies' ? 'showMovie' : 'showTv';
})
</script>

<template>
  <div class="card media-card" ref="media-card" :aria-hidden="loading">
    <div v-if="loading" class="bd-placeholder-img card-img-top"></div>
    <img v-else :src="cardPosterUrl" alt="..." class="card-img">
    <score :score="media?.vote_average ?? 0" :loading="loading" class="score"></score>
    <div class="card-body d-none">
      <h5 class="card-title" :class="{'placeholder-glow': loading}">
        <span v-if="loading" class="placeholder col-6"></span>
        <template v-else>{{ media?.title }}</template>
      </h5>
      <p class="card-text" :class="{'placeholder-glow': loading}">
        <template v-if="loading">
          <span v-for="n in 5" :key="`pl_${n}`" class="placeholder" :class="'col-'+n"></span>
        </template>
        <template v-else>{{ media?.vote_average}}</template>
      </p>
    </div>
    <router-link v-if="!loading && media?.id" class="stretched-link"
                 :to="{ name: routeName, params: { id: media.id }}"
    ></router-link>
  </div>
</template>

<style scoped>
.score {
  /* Position the score button on the poster */
  position: absolute;
  bottom: -5px;
  right: -10px;
}
</style>
