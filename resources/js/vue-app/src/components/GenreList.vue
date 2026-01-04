<script setup lang="ts">
import type {Genre} from "@/stores/genres.ts";

defineProps<{
  genres: Genre[]
}>();

const numFormatter = Intl.NumberFormat('da-DK');
</script>

<template>
    <ul>
        <template v-if="genres.length">
            <li v-for="genre in genres" :key="'mg_'+genre.id">
              <span>{{ genre.name }}</span>
              <small class="text-right">
                ({{ numFormatter.format(genre.total_count ?? 0) }} titles)
              </small>
            </li>
        </template>
        <template v-else>
            <li class="placeholder-glow"><span class="placeholder col-5"></span></li>
            <li class="placeholder-glow"><span class="placeholder col-7"></span></li>
            <li class="placeholder-glow"><span class="placeholder col-4"></span></li>
            <li class="placeholder-glow"><span class="placeholder col-6"></span></li>
            <li class="placeholder-glow"><span class="placeholder col-7"></span></li>
        </template>
    </ul>
</template>

