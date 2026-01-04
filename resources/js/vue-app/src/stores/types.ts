import {Movie, Tv} from '@/stores/media';

export interface Page {
  page: number;
  total_pages: number;
  total_results: number;
  results: Movie[]|Tv[];
}
