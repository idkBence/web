<template>
  <div style="width: 100%; height: 10vh; background-color: red; border-bottom: 1.5vh yellow solid;">
    <h1 class="text-center mt-2 text-white">Vándorcirkusz</h1>
  </div>

  <div class="container mt-4">
    <div class="row">
      <div class="col-lg-3">
        <Artist :allArtists="allArtists" @update-needed="getAllArtists(), getAllPerformances()" />
      </div>
      <div class="col-lg-9">
        <Performances :allArtists="allArtists" :allPerformances="allPerformances"
          @update-needed="getAllArtists(), getAllPerformances()" />
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import Artist from './components/Artist.vue';
import Performances from './components/Performances.vue';

const allArtists = ref([])
const getAllArtists = async () => {
  try {
    const response = await fetch('http://localhost:8000/api/artistak')
    const result = await response.json();
    allArtists.value = result;
  } catch (error) {
    console.error(error);
  }
}
onMounted(getAllArtists);

const allPerformances = ref([]);
const getAllPerformances = async () => {
  try {
    const response = await fetch('http://localhost:8000/api/produkciok');
    const result = await response.json();
    allPerformances.value = result;
  } catch (error) {
    console.error(error);
  }
}
onMounted(getAllPerformances);
</script>

<style>
.btn-warning {
  color: brown;
  border: brown 2px solid;
  font-weight: 600;
}

h6 {
  color: #ffc629;
}
</style>
