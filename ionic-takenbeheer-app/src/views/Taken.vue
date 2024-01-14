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
      <ion-button expand="block" color="success" @click="createTask">Maak Taak Aan</ion-button>
    </ion-item>

    <ion-content :fullscreen="true">
      <ion-header collapse="condense">
        <ion-toolbar>
          <ion-title size="large">Taken Overzicht</ion-title>
        </ion-toolbar>
      </ion-header>

      <ion-list-header>
        <ion-label class="labels">
          <ion-row>
            <ion-col size="4">Naam</ion-col>
            <ion-col size="4">Datum</ion-col>
            <ion-col size="4">Status</ion-col>
          </ion-row>
        </ion-label>
      </ion-list-header>

      <ion-list>
        <ion-item v-for="taak in taken" :key="taak.id">
          <ion-row>
            <ion-col size="4" class="taskname">{{ taak.taskname }}</ion-col>
            <ion-col size="4" class="datetime">{{ taak.datetime }}</ion-col>
            <ion-col size="4" class="status">{{ taak.status }}</ion-col>
            <ion-col size="4">
              <ion-select :value="taak.status_id" placeholder="Wijzig Status" @ionChange="updateStatus(taak.task_id, $event.detail.value)">
                <ion-select-option value="1">Not done</ion-select-option>
                <ion-select-option value="2">Doing</ion-select-option>
                <ion-select-option value="3">Done</ion-select-option>
              </ion-select>
          </ion-col>
          </ion-row>
        </ion-item>
      </ion-list>
    </ion-content>
  </ion-page>
</template>
  
<script setup>
import { ref, inject, onMounted, watchEffect } from 'vue';
import { onIonViewWillEnter, IonPage, IonHeader, IonToolbar, IonTitle, IonContent, IonList, IonLabel, IonItem, IonCol, IonRow, IonButton, IonToast, IonInput, IonListHeader, IonSelect, IonSelectOption, toastController } from '@ionic/vue';

// inject axios
const axios = inject('axios');

//Local Storage
var groepid = localStorage.getItem('groupId');

// Voor profile pic
const username = ref("");
const profileImage = ref(null);

// Voor taken
const taakNaam = ref("");
const taken = ref([]);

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


// Voor task maken
const createTask = () => {
const currentDate = new Date().toISOString();

      if (!taakNaam.value.trim()) {
                console.error('Error: Task name cannot be empty.');
                showErrorToast('Veld kan niet leeg zijn.')
                return;
            }
  axios
    .post('https://flaviomattioli.be/GroepWerk/createTask.php',  {
        groep_id: groepid,
        taskname: taakNaam.value
      })
    .then(response => {
      // controleer de response
      console.log(response);
      if(response.status !== 200) {
        console.log(response.status);
      } else {
        // maak de velden leeg
        taakNaam.value = '';
        showToast("Taak aangemaakt.");
        getTasks();
      }
    })
    .catch(error => {
      console.error('Error creating task:', error);
    });
}

const updateStatus = (taskId, newStatusId) => {
  console.log('updateStatus called with', taskId, newStatusId);
  axios.post('https://flaviomattioli.be/GroepWerk/updateTaskStatus.php', {
      task_id: taskId,
      status_id: newStatusId
    })
    .then(response => {
      console.log(response);
      if(response.status !== 200) {
        console.error('Failed to update task status:', response.status);
      } else {
        getTasks();
      }
    })
    .catch(error => {
      console.error('Error updating task status:', error);
    });
};

const getTasks = () => {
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



//onMounted(getTasks);
onIonViewWillEnter(() => {
  console.log("will enter");
  const storedUsername = localStorage.getItem("username");
  if (storedUsername) {
    username.value = storedUsername;
    fetchProfileImage(username.value);
  } else {
    console.error("Username not found in localStorage");
  }
  taken.value = null
  groepid =localStorage.getItem('groupId');
  getTasks();
});
/*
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
watchEffect(() => {
  console.log("watch")
  localStorage.getItem('groupId');
  getTasks();
});*/
  </script>


<style scoped>
@import '../css/ProfielfotoNaam.scss';
@import '../css/Toaster.scss';
@import '../css/Taken.scss';
</style>