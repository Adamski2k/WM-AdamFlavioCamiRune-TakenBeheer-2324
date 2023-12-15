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
      <ion-button class="buttons" @click="getGroepen">Ophalen gegevens groepen</ion-button>

      <!-- Lijst van groepen -->
      <ion-list>
        <ion-label class="labels">Groepen</ion-label>
        <ion-item v-for="groep in groepen" :key="groep.name">
          <ion-row class="align-items-stretch">
            <ion-col size="auto" class="center-content">
              <ion-label>{{ groep.name }}</ion-label>
            </ion-col>
            <ion-col size="auto" class="center-content">
              <ion-select class="dropdown" placeholder="Select User" v-model="groep.selectedUser">
                <ion-select-option v-for="user in users" :key="user.username" :value="user.username">{{ user.username }}</ion-select-option>
              </ion-select>
            </ion-col>
            <ion-col size="auto" class="center-content">
              <ion-button @click="voegLidToe(groep.name, geselecteerdLid)">Voeg Toe</ion-button>
            </ion-col>
            <ion-col size="auto" class="center-content">
              <ion-button @click="verwijderGebruikerUitGroep(groep)">Verwijder Gebruiker</ion-button>
            </ion-col>
          </ion-row>
        </ion-item>
      </ion-list>
    </ion-content>
  </ion-page>
</template>


<script setup>
import { ref, inject, onMounted } from 'vue';
import { IonPage, IonHeader, IonToolbar, IonTitle, IonContent, IonList, IonLabel, IonItem, IonButton, IonBackdrop } from '@ionic/vue';

const groepen = ref([]);

// Ref for storing the list of users
const users = ref([]);

const axios = inject('axios'); // inject axios

const fetchUsers = () => {
  // Implement the API call to fetch users
  // Replace with your actual API endpoint
  axios.get('https://flaviomattioli.be/GroepWerk/getUsers.php')
    .then((response) => {
      // Assuming the response data is an array of usernames
      users.value = response.data.data; // You may need to adjust if your response structure is different
      console.log('Fetched users:', users.value);
    })
    .catch((error) => {
      console.error('Error fetching users:', error);
    });
};

const verwijderGebruikerUitGroep = (groep) => {
  // Log de waarden voor debugging doeleinden
  console.log('Verwijderen:', groep.selectedUser, 'uit groep:', groep.name);

  const gebruikersnaam = groep.selectedUser;
  const groepsnaam = groep.name;

  axios.post('https://flaviomattioli.be/GroepWerk/verwijderGebruikerUitGroep.php', { gebruikersnaam, groepsnaam })
  .then(response => {
    // Verwerk de response
    getGroepen(); // Herlaad de groepen na verwijdering
  })
  .catch(error => {
    // Verwerk eventuele fouten
  });
};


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
onMounted(fetchUsers);
</script>

<style scoped>
@import 'src/css/GroepenOverzicht.scss';
</style>
