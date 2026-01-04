<script setup lang="ts">
import {computed, onMounted, ref} from "vue";
import {type Page} from "../stores/types.ts";
import {useConfigurationStore} from "@/stores/configuration.ts";
import axios from "axios";
import PosterCard from "@/components/posterCard.vue";

const config = useConfigurationStore();
const detailsLoaded = ref(false);

const props = defineProps<{
  type: string
}>();

const page = ref<Page>({page: 0, total_pages: 0, total_results: 0, results: []});
const pageLoaded = ref(false);

onMounted(() => {
  axios.get(`/api/${props.type}/top5`)
    .then(async res => {
      page.value = res.data as Page;
      pageLoaded.value = true;
    });
  config.getDetails().then(() => {
    detailsLoaded.value = true;
  });
});

const loading = computed<boolean>(() => {
  return !(detailsLoaded.value && pageLoaded.value);
});

</script>

<template>
  <div class="row">
    <h4 class="text-capitalize">Top 5 {{type}}</h4>
    <div v-for="n in 5" :key="`t5_${type}_${n}`" class="top-5-container">
      <poster-card :loading="loading" :media="page.results[n-1]" :type="type"></poster-card>
    </div>
  </div>
</template>

<style scoped>
.top-5-container {
  width: calc(20% - 10px);
  //margin-right: 10px;
}

</style>
