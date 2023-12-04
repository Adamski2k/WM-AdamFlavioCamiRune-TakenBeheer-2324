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
import { ref, inject } from 'vue';
import { IonPage, IonHeader, IonToolbar, IonTitle, IonContent, IonList, IonLabel, IonItem, IonButton } from '@ionic/vue';

const groepen = ref([]);

const axios = inject('axios'); // inject axios

// Functie om groepen op te halen op basis van gebruikersnaam
const getGroepen = () => {
  const postData = new FormData();
  postData.append('username', 'deGebruikersnaam');

  axios.post('https://flaviomattioli.be/GroepWerk/JouwGroepen.php', postData)
    .then(response => {
      // Verwerk de response zoals eerder
      if(response.status !== 200) {
        console.error('Response status:', response.status);
        return;
      }
      if(!response.data || typeof response.data !== 'object') {
        console.error('Ongeldige response structuur:', response.data);
        return;
      }
      groepen.value = response.data.data;
    })
    .catch(error => console.error('Fout bij het ophalen van groepen:', error));
};

</script>
