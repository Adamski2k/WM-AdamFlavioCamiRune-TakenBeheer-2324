<template>
  <ion-page>
    <ion-header>
      <ion-toolbar>
        <img src="https://flaviomattioli.be/GroepWerk/foto/logoResized.png" class="logo-image"/>
        <img src="https://flaviomattioli.be/GroepWerk/foto/Takenbeheer.png" class="logo-name"/>
        <div class="toolbar-content">
          <ion-title>Groepenoverzicht</ion-title>
          <div class="user-info-container">
            <img v-if="profileImage" :src="profileImage" alt="Profiel Foto" class="user-profile-image" />
            <img v-else src="https://flaviomattioli.be/GroepWerk/defaultpfp.png" alt="Standaard Profiel" class="user-profile-image" />
            <span class="user-username">{{ username }}</span>
          </div>
        </div>
      </ion-toolbar>
    </ion-header>

    <ion-content :fullscreen="true">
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
              <ion-button color="success" @click="fetchGroupId(groep.groep_id)">Bekijk Taken Van Deze Groep</ion-button>
            </ion-col>
          </ion-row>
        </ion-item>
      </ion-list>
    </ion-content>
  </ion-page>
</template>

<script setup>
import { ref, inject } from 'vue';
import { useRouter } from 'vue-router';
import { IonPage, IonHeader, IonToolbar, IonTitle, IonContent, IonList, IonLabel, IonItem, IonButton, IonRow, IonCol, IonSelect, IonSelectOption, onIonViewWillEnter, IonToast } from '@ionic/vue';

// Extra
const router = useRouter();
const axios = inject('axios'); // inject axios

// Voor groepen
const groepen = ref([]);

// Voor lijst van gebruikers te storen
const users = ref([]);

// Voor profile pic
const username = ref("");
const profileImage = ref(null);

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

// Fetch de id van de groepen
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

    // Log
    console.log('Groepen succesvol geladen');
  })
  .catch(error => {
    console.error('Fout bij het ophalen van groepen:', error);
  });
};

// Functie om lid toe te voegen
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

// Functie om lid te verwijderen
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

// Functie voor profielfoto op te halen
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

onIonViewWillEnter(() => {
  fetchUsers();
  const storedUsername = localStorage.getItem("username");

  if (storedUsername) {
    username.value = storedUsername;
    fetchProfileImage(username.value);
  } else {
    console.error("Username not found in localStorage");
  }
  getGroepen();
});
/*
// Inladen bij paginaklik
onMounted(() => {
  const storedUsername = localStorage.getItem("username");

  if (storedUsername) {
    username.value = storedUsername;
    fetchProfileImage(username.value);
  } else {
    console.error("Username not found in localStorage");
  }
});

// Roep getGroepen aan bij het laden van de component
onMounted(getGroepen);
onMounted(fetchUsers);
*/
// Code voor GroepenOverzicht refresh elke keer als naar dit tablad wordt geswitched
router.beforeEach((to, from, next) => {
  if (to.path === '/tabs/groepenoverzicht') {
    console.log('Navigeren naar Groepen Overzicht, groepen worden opgehaald.');
    getGroepen();
  }
  next();
});

</script>

<style scoped>
@import '../css/GroepenOverzicht.scss';
@import '../css/Toaster.scss';
@import '../css/ProfielfotoNaam.scss';
</style>
