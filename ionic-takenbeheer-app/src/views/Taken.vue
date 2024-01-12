<template>
  <ion-page>
    <ion-header>
      <ion-toolbar>
        <div class="toolbar-content">
        <ion-title>Taken</ion-title>
          <div class="user-info-container">
            <img v-if="profileImage" :src="profileImage" alt="Profiel Foto" class="user-profile-image" />
            <img v-else src="https://flaviomattioli.be/GroepWerk/defaultpfp.png" alt="Standaard Profiel" class="user-profile-image" />
            <span class="user-username">{{ username }}</span>
          </div>
        </div>
      </ion-toolbar>
    </ion-header>

    <ion-item>
      <ion-label position="floating">Taak Naam</ion-label>
      <ion-input :value="taakNaam" @input="taakNaam = $event.target.value"></ion-input>
    </ion-item>

    <ion-item>
        <ion-button id="create-task" expand="block" color="success" @click="() => { createTask(); }">Maak Taak Aan</ion-button>
        <ion-toast trigger="create-task" cssClass="green-toast" message="Taak aangemaakt!" :duration="5000"></ion-toast>
    </ion-item>

      <ion-content :fullscreen="true">
        <ion-header collapse="condense">
          <ion-toolbar>
            <ion-title size="large">Taken Overzicht</ion-title>
          </ion-toolbar>
          </ion-header>

            <ion-list>
              <ion-label class="labels">Taken</ion-label>
            </ion-list>
            <ion-item v-for="taak in taken" :key="taak.taskname">
          <ion-row class="align-items-stretch">
            <ion-col size="auto" class="center-content">
              <ion-label>{{ taak.taskname }} - {{ taak.datetime }} - {{ taak.status_id }} </ion-label>
            </ion-col>
          </ion-row>
        </ion-item>
    </ion-content>
  </ion-page>

  </template>
  
<script setup>
import { ref, inject, onMounted, watchEffect } from 'vue';
import { IonPage, IonHeader, IonToolbar, IonTitle, IonContent, IonList, IonLabel, IonItem, IonCol, IonRow, IonButton, IonToast, IonInput } from '@ionic/vue';

// inject axios
const axios = inject('axios');

// Voor profile pic
const username = ref("");
const profileImage = ref(null);

const newTask = ref({
  taakNaam: '',
});

const createTask = () => {
  const currentDate = new Date().toISOString();

  axios
    .post('https://flaviomattioli.be/GroepWerk/createTask.php',  {
        taakNaam: taakNaam.value, 
        status_id: 0,
        datum: currentDate
      })
    .then(response => {
      // controleer de response
      console.log(response);
      if(response.status !== 200) {
        console.log(response.status);
      } else {
        // maak de velden leeg
        taakNaam.value = '';
      }
    })
    .catch(error => {
      console.error('Error creating task:', error);
    });
}

  const taken = ref([]);

  const getTasks = () => {
  const groepid = localStorage.getItem('groupId');
  console.log(groepid)
  axios.post('https://flaviomattioli.be/GroepWerk/getTask.php', {
    groep_id: groepid
  }, {
    headers: {
      'Content-Type': 'application/json'
    }
  })
  .then(response => {
    if (response.status !== 200) {
      console.error('Response status:', response.status);
      return; 
    }
    if (!response.data || typeof response.data !== 'object') {
      console.error('Ongeldige response structuur:', response.data);
      return;
    }
    taken.value = response.data.data; // Verwerk de response data
    console.log(response.data.data)
  })
  .catch(error => console.error('Fout bij het ophalen van taken:', error));
};

// functie voor profielfoto op te halen
const fetchProfileImage = (username) => {
  fetch(`https://flaviomattioli.be/GroepWerk/getpfp.php?username=${username}`)
    .then(response => response.json())
    .then(data => {
      if (data.status === 'success') {
        profileImage.value = data.image;
      } else {
        profileImage.value = 'https://flaviomattioli.be/GroepWerk/defaultpfp.png';
      }
    })
    .catch(error => {
      console.error('Fout bij het ophalen van de profielfoto:', error);
      profileImage.value = 'https://flaviomattioli.be/GroepWerk/defaultpfp.png';
    });
};

// Bij inladen pagina
onMounted(() => {
  const storedUsername = localStorage.getItem("username");

  if (storedUsername) {
    username.value = storedUsername;
    fetchProfileImage(username.value);
  } else {
    console.error("Username not found in localStorage");
  }
});

onMounted(getTasks);

watchEffect(() => {
  localStorage.getItem('groupId');
  getTasks();
});
  </script>


<style scoped>
@import '../css/ProfielfotoNaam.scss';
@import '../css/Toaster.scss';
@import '../css/Taken.scss';
</style>