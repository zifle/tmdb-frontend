<script setup lang="ts">
import {computed} from "vue";

const props = defineProps<{
  score: number,
  loading: boolean,
}>()

const percentageScore = computed(() => Math.round(props.score*10));
const colour = computed(() => {
  if (props.loading) {
    return 'grey';
  }
  // Dynamically set the background-colour of the score-button, based on the average score from red-green
  const perc = percentageScore.value / 100
  const hue = (perc*90).toString(10);
  return `hsl(${hue},90%,60%)`;
})
const accentColour = computed(() => {
  if (props.loading) {
    return 'grey';
  }
  const perc = percentageScore.value / 100
  const hue = (perc*90).toString(10);
  return `hsl(${hue},40%,30%)`;
})
</script>

<template>
  <div class="score-container">
    <div class="score-inset">
      <span class="score-text fw-bold fs-5">
        <template v-if="!loading">
          {{ percentageScore/10 }}
        </template>
      </span>
    </div>
  </div>
</template>

<style scoped>
.score-container {
  background-color: v-bind('colour');
  display: block;
  width: 50px;
  height: 50px;
  border-radius: 25px;
  box-shadow: 1px 1px 10px black;
}

.score-inset {
  box-shadow: inset -1px -1px 4px 1px v-bind('accentColour');
  border-radius: 50%;
}

.score-text {
  text-align: center;
  vertical-align: middle;
  line-height: 50px;
  display: inline-block;
  width: 100%;
  font-family: math;
}
</style>
