import {defineStore} from "pinia";
import {ref} from "vue";
import axios from "axios";

export type Details = {
  images: {
    base_url: string;
    secure_base_url: string;
    backdrop_sizes: string[];
    logo_sizes: string[];
    poster_sizes: string[];
    profile_sizes: string[];
    still_sizes: string[];
  };
  change_keys: string[];
};

export const useConfigurationStore = defineStore('configuration', () => {
  const details = ref<Details|null>(null);
  let detailsFetcher: Promise<Details>|null = null;

  async function getDetails() {
    if (details.value == null) {
      if (detailsFetcher == null) {
        detailsFetcher = new Promise<Details>(async res => {
          const resp = await axios.get('/api/configuration/details');
          details.value = resp.data;
          res(resp.data.data);
        });
      }
      return await detailsFetcher;
    }
    return details.value;
  }

  return {getDetails, details};
});
