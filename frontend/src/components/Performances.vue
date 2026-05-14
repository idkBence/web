<template>
  <form style="background-color: lightgoldenrodyellow; border: 2px brown solid;" @submit.prevent="createPerformance">
    <div style="background-color: brown;" class="p-2">
      <h6>ÚJ TÁRSULATI TAG</h6>
    </div>
    <div class="p-3">
      <div class="row">
        <div class="col">
          <label class="form-label" for="artist">Artista kiválasztása</label>
          <select id="artist" class="form-select" v-model="form.artist_id">
            <option value="" disabled selected>-- Válasszon artistát --</option>
            <option v-for="artist in props.allArtists.filter(a => a.is_ready == 1)" :key="artist.id" :value="artist.id">
              {{
                artist.name }} </option>
          </select>
        </div>
        <div class="col">
          <label class="form-label" for="production">Produkció neve</label>
          <input type="text" id="production" class="form-control" v-model="form.act_name">
        </div>
        <div class="col">
          <input type="submit" value="Műsorra tűz" class="btn btn-warning w-100 mt-3"
            style="background-color: lightgoldenrodyellow;">
        </div>
      </div>
    </div>
  </form>

  <div style="background-color: lightgoldenrodyellow; border: 2px brown solid;" class="my-4">
    <div style="background-color: brown;" class="p-2">
      <h6>AZ ESTI GÁLAMŰSOR PROGRAMJA</h6>
    </div>
    <div class="p-3">
      <table class="table">
        <thead>
          <tr>
            <th scope="col" style="background-color: lightgoldenrodyellow;">Artista</th>
            <th scope="col" style="background-color: lightgoldenrodyellow;">Produkció</th>
            <th scope="col" style="background-color: lightgoldenrodyellow;">Időtartam</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="performance in props.allPerformances" :key="performance.id">
            <td scope="row" style="background-color: lightgoldenrodyellow;">{{allArtists.find(a => a.id ==
              performance.artist_id).name}}</td>
            <td style="background-color: lightgoldenrodyellow;">{{ performance.act_name }}</td>
            <td style="background-color: lightgoldenrodyellow;">{{ performance.duration }} perc</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';

const props = defineProps({
  allArtists: Array,
  allPerformances: Array
});

const emits = defineEmits(['update-needed']);

const form = ref({
  artist_id: '',
  act_name: ''
});

const createPerformance = async () => {
  try {
    const response = await fetch('http://localhost:8000/api/produkciok', {
      method: 'POST',
      headers: {
        'Content-type': 'application/json',
        accept: 'application/json'
      },
      body: JSON.stringify({
        "artist_id": form.value.artist_id,
        "act_name": form.value.act_name,
        "duration": Math.floor(Math.random() * 10) + 5
      })
    });
    const putResponse = await fetch(`http://localhost:8000/api/artistak/${form.value.artist_id}`, {
      method: 'PUT',
      headers: {
        'Content-type': 'application/json',
        accept: 'application/json'
      }
    });
    if (response.ok && putResponse.ok) {
      form.value.artist_id = '';
      form.value.act_name = '';
      emits("update-needed");
    }
  } catch (error) {
    console.error(error);
  }
}
</script>
