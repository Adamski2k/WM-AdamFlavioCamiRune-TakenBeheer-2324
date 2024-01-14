<template>
  <ion-page>
    <ion-header>
      <ion-toolbar>
        <div class="toolbar-content">
          <ion-title>Maak Groep aan</ion-title>
          <div class="user-info-container">
            <img v-if="profileImage" :src="profileImage" alt="Profiel Foto" class="user-profile-image" />
            <img v-else src="https://flaviomattioli.be/GroepWerk/defaultpfp.png" alt="Standaard Profiel" class="user-profile-image" />
            <span class="user-username">{{ username }}</span>
          </div>
        </div>
      </ion-toolbar>
    </ion-header>
    <ion-content :fullscreen="true">
      <div class="ion-padding">
        <ion-item>
          <ion-label position="floating">Group Name</ion-label>
          <ion-input :value="groupName" @input="groupName = $event.target.value"></ion-input>
          <ion-button expand="block" color="success" @click="() => { createGroup(); logGroup(); hapticsImpactLight() }">Create</ion-button>
      </ion-item>
      </div>
    </ion-content>
  </ion-page>
</template>

<script setup>
import { ref, inject } from 'vue';
import { IonPage, IonHeader, IonToolbar, IonTitle, IonContent,IonButton, IonLabel, IonItem, IonInput, onIonViewWillEnter, toastController} from '@ionic/vue';
import { Haptics, ImpactStyle } from '@capacitor/haptics'; 

// Inject Axios
const axios = inject('axios') 

// Voor Groepen
const groupName = ref('');

// Voor profile pic
const username = ref("");
const profileImage = ref(null);

// Toaster
const showToast = (message) => {
  toastController.create({
    message: message,
    duration: 2000,
    color: 'success'
  }).then(toast => {
    toast.present();
  });
};

const showErrorToast = (message) => {
  toastController.create({
    message: message,
    duration: 2000,
    color: 'danger'
  }).then(toast => {
    toast.present();
  });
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

const createGroup = () => {
  if (!groupName.value.trim()) {
    console.error('Error: Task name cannot be empty.');
    showErrorToast('Veld kan niet leeg zijn.')
    return;
  }
  const username = localStorage.getItem('username');
  axios
    .post('https://flaviomattioli.be/GroepWerk/createGroep.php',  {
        name: groupName.value, 
        username: username
      })
    .then(response => {
      // controleer de response
      console.log(response);
      if(response.status !== 200) {
        console.log(response.status);
      } else {
        // maak de velden leeg
        showToast("Groep aangemaakt.");
        groupName.value = '';
      }
    }) ;
}

onIonViewWillEnter(() => {
  const storedUsername = localStorage.getItem("username");

  if (storedUsername) {
    username.value = storedUsername;
    fetchProfileImage(username.value);
  } else {
    console.error("Username not found in localStorage");
  }
});
/*
onMounted(() => {
  const storedUsername = localStorage.getItem("username");

  if (storedUsername) {
    username.value = storedUsername;
    fetchProfileImage(username.value);
  } else {
    console.error("Username not found in localStorage");
  }
});
*/
const logGroup = () =>{
  const username = localStorage.getItem('username');
  console.log(`group name: ${groupName.value} username: ${username}`);
};

const hapticsImpactLight = async () => {
  await Haptics.vibrate();
};

</script>

<style scoped>
@import '../css/Toaster.scss';
@import '../css/ProfielfotoNaam.scss';
</style>
