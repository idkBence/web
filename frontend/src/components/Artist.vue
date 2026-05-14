<template>
    <input type="button" value="Űrlap elrejtése" class="btn btn-warning w-100 mb-3" @click.prevent="hide">
    <form v-if="!isHidden" @submit.prevent="createArtist"
        style="background-color: lightgoldenrodyellow; border: 2px brown solid;">
        <div style="background-color: brown;" class="p-2">
            <h6>ÚJ TÁRSULATI TAG</h6>
        </div>
        <div class="p-3">
            <label class="form-label" for="artist_name">Művésznév</label>
            <input type="text" id="artist_name" class="form-control" v-model="form.name">
            <label class="form-label mt-3" for="speciality">Specialitás</label>
            <select id="speciality" class="form-select" v-model="form.speciality">
                <option value="" disabled selected>-- Válasszon specialitást --</option>
                <option value="Zsonglőr">Zsonglőr</option>
                <option value="Artista">Artista</option>
                <option value="Bűvész">Bűvész</option>
                <option value="Erőművész">Erőművész</option>
            </select>
            <input type="submit" value="Szerződtetés" class="btn btn-warning w-100 mt-3">
        </div>
    </form>

    <div style="background-color: lightgoldenrodyellow; border: 2px brown solid;" class="my-4">
        <div style="background-color: brown;" class="p-2">
            <h6>TÁRSULATUNK TAGJAI</h6>
        </div>
        <div class="p-3">
            <div v-for="artist in props.allArtists" :key="artist.id">
                <span class="fw-bold"> {{ artist.name }} </span> - <span> {{ artist.speciality }} </span> <br> <span
                    v-if="artist.is_ready == 0"> Éppen fellépése van </span> <span v-else> Szabad a porondra </span>
                <hr>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';

const props = defineProps({
    allArtists: Array
});

const emits = defineEmits(['update-needed']);

const form = ref({
    name: '',
    speciality: ''
});

const isHidden = ref(false)
const hide = () => {
    if (isHidden.value == false) {
        isHidden.value = true;
    } else {
        isHidden.value = false;
    }
}

const createArtist = async () => {
    try {
        const response = await fetch('http://localhost:8000/api/artistak', {
            method: 'POST',
            headers: {
                'Content-type': 'application/json',
                accept: 'application/json'
            },
            body: JSON.stringify({
                "name": form.value.name,
                "speciality": form.value.speciality
            })
        })
        if (response.ok) {
            form.value.name = '';
            form.value.speciality = '';
            emits("update-needed");
        }
    } catch (error) {
        console.error(error);
    }
}
</script>
