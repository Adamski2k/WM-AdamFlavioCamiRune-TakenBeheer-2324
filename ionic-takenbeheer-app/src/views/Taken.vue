<template>
    <ion-page>
      <ion-header>
        <ion-toolbar>
          <ion-title>Taken</ion-title>
        </ion-toolbar>
      </ion-header>
      <ion-item>
          <ion-label position="floating">Taak Naam</ion-label>
          <ion-input :value="taakNaam" @input="taakNaam = $event.target.value"></ion-input>
          <ion-button id="create-group" expand="block" color="success" @click="() => { createGroup(); logGroup(); hapticsImpactLight() }">Maak Taak Aan</ion-button>
          <ion-toast trigger="create-group" cssClass="green-toast" message="Groep aangemaakt!" :duration="5000"></ion-toast>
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
import { IonPage, IonHeader, IonToolbar, IonTitle, IonContent, IonList, IonLabel, IonItem, IonCol, IonRow, IonButton } from '@ionic/vue';

const axios = inject('axios'); // inject axios

const newTask = ref({
  taskname: '',
  datetime: '',
  status_id: ''
});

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

watchEffect(() => {
  localStorage.getItem('groupId');
  getTasks();
});
  </script>
  