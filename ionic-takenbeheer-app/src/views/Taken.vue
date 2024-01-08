<template>
    <ion-page>
      <ion-header>
        <ion-toolbar>
          <ion-title>Taken</ion-title>
        </ion-toolbar>
      </ion-header>
      <ion-content :fullscreen="true">
        <ion-header collapse="condense">
          <ion-toolbar>
            <ion-title size="large">Taken Overzicht</ion-title>
          </ion-toolbar>
          </ion-header>

            <!-- Knop voor het ophalen van taken -->
            <ion-button class="buttons" @click="getTasks">Ophalen gegevens taken</ion-button>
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
import { ref, inject, onMounted } from 'vue';
import { IonPage, IonHeader, IonToolbar, IonTitle, IonContent, IonList, IonLabel, IonItem, IonButton } from '@ionic/vue';

const axios = inject('axios'); // inject axios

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

onMounted(getTasks);

onMounted(getTasks);
  </script>
  