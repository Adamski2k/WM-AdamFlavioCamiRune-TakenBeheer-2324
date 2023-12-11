<template>
  <ion-page>
    <ion-header>
      <ion-toolbar>
        <ion-title>Groepen Overzicht</ion-title>
      </ion-toolbar>
    </ion-header>
    <ion-content :fullscreen="true">
      <ion-header collapse="condense">
        <ion-toolbar>
          <ion-title size="large">Groepen Overzicht</ion-title>
        </ion-toolbar>
      </ion-header>

      <!-- Knop voor het ophalen van groepen -->
      <ion-button @click="getGroepen">Ophalen gegevens groepen</ion-button>

      <!-- Lijst van groepen -->
      <ion-list>
        <ion-item v-for="groep in groepen" :key="groep.id">
          <ion-label :title="groep.id">{{ groep.naam }}</ion-label>
        </ion-item>
      </ion-list>
    </ion-content>
  </ion-page>
</template>

<script setup>
import { ref, inject, onMounted } from 'vue';
import { IonPage, IonHeader, IonToolbar, IonTitle, IonContent, IonList, IonLabel, IonItem, IonButton } from '@ionic/vue';

const groepen = ref([]);

const axios = inject('axios'); // inject axios

// Functie om groepen op te halen van de ingelogde gebruiker
const getGroepen = () => {
  const username = localStorage.getItem('username'); // Haal de gebruikersnaam op uit localStorage
  if (!username) {
    console.error('Gebruiker niet ingelogd');
    return;
  }

  // Verstuur de gebruikersnaam als JSON
  axios.post('https://flaviomattioli.be/GroepWerk/JouwGroepen.php', JSON.stringify({ username: username }), {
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
    groepen.value = response.data.data; // Verwerk de response data
  })
  .catch(error => console.error('Fout bij het ophalen van groepen:', error));
};

// Roep getGroepen aan bij het laden van de component
onMounted(getGroepen);
</script>
