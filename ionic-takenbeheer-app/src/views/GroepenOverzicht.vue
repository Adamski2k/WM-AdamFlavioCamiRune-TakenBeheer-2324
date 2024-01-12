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
              <ion-select class="dropdown" placeholder="Select User" v-model="groep.selectedUser" >
                <ion-select-option v-for="user in users" :key="user.username" :value="user.username">{{ user.username }}</ion-select-option>
              </ion-select>
            </ion-col>
            <ion-col size="auto" class="center-content">
              <ion-button id="voeg-gebruiker" @click="voegLidToe(groep.groep_id, groep.selectedUser)">Voeg Toe</ion-button>
              <ion-toast trigger="voeg-gebruiker" cssClass="green-toast" message="Gebruiker toegevoegd aan groep." :duration="5000"></ion-toast>
            </ion-col>
            <ion-col size="auto" class="center-content">  
              <ion-button id="verwijder-gebruiker" color="danger" @click="verwijderLid(groep.groep_id, groep.selectedUser)">Verwijder Gebruiker</ion-button>
              <ion-toast trigger="verwijder-gebruiker" cssClass="red-toast" message="Gebruiker verwijdert van groep." :duration="5000"></ion-toast>
            </ion-col>
            <ion-col size="auto" class="center-content">
              <ion-button color="success" @click="fetchGroupId(groep.groep_id)">Bekijk Taken</ion-button>
            </ion-col>
          </ion-row>
        </ion-item>
      </ion-list>
    </ion-content>
  </ion-page>
</template>


<script setup>
import { ref, inject, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { IonPage, IonHeader, IonToolbar, IonTitle, IonContent, IonList, IonLabel, IonItem, IonButton, IonRow, IonCol, IonSelect, IonSelectOption, IonBackdrop, IonToast } from '@ionic/vue';

const router = useRouter();

const groepen = ref([]);

const groupids = ref([]);

// Ref for storing the list of users
const users = ref([]);

const axios = inject('axios'); // inject axios

const fetchUsers = () => {
  axios.get('https://flaviomattioli.be/GroepWerk/getUsers.php')
    .then((response) => {
      // response data is array van usernames
      users.value = response.data.data; 
      console.log('Fetched users:', users.value);
    })
    .catch((error) => {
      console.error('Error fetching users:', error);
    });
};

const fetchGroupId = (groupId) => {
   console.log('Group ID:', groupId)
   localStorage.setItem('groupId', groupId); // Save groupId naar local storage
   router.push('/tabs/taken'); // Navigeert op het drukken van de knop naar de taken pagina.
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

const voegLidToe = (groupId, selectedUser) => {
  console.log('Selected User:', selectedUser, 'Group ID:', groupId);

  const postData = new FormData();
      postData.append('username', selectedUser);
      postData.append('groep_id', groupId);
      console.log('Sending:', { groupId, selectedUser });

      axios.post('https://flaviomattioli.be/GroepWerk/addUserToGroep.php', postData)
        .then((response) => {
          console.log('User added to group:', response.data);
        })
        .catch((error) => {
          console.error('Error adding user to group:', error);
        });
}

const verwijderLid = (groupId, selectedUser) => {
  console.log('Selected User to Delete:', selectedUser, 'Group ID:', groupId);

  const postData = new FormData();
  postData.append('username', selectedUser);
  postData.append('groep_id', groupId);
  console.log('Sending for Deletion:', { groupId, selectedUser });

  axios.post('https://flaviomattioli.be/GroepWerk/verwijderGebruikerUitGroep.php', postData)
    .then((response) => {
      console.log('User deleted from group:', response.data);
    })
    .catch((error) => {
      console.error('Error deleting user from group:', error);
    });
}

</script>

<style scoped>
@import '../css/GroepenOverzicht.scss';
@import '../css/Toaster.scss';
</style>
