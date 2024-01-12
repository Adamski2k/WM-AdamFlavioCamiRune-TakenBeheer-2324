<template>
  <ion-page>
    <ion-header>
      <ion-toolbar>
        <ion-title>Create Group</ion-title>
      </ion-toolbar>
    </ion-header>
    <ion-content :fullscreen="true">
      <div class="ion-padding">
        <ion-item>
          <ion-label position="floating">Group Name</ion-label>
          <ion-input :value="groupName" @input="groupName = $event.target.value"></ion-input>
          <ion-button id="create-group" expand="block" color="success" @click="() => { createGroup(); logGroup(); hapticsImpactLight() }">Create</ion-button>
          <ion-toast trigger="create-group" cssClass="green-toast" message="Groep aangemaakt!" :duration="5000"></ion-toast>
      </ion-item>
      </div>
    </ion-content>
  </ion-page>
</template>

<script setup>
import { ref, inject } from 'vue';
import { IonPage, IonHeader, IonToolbar, IonTitle, IonContent,IonButton, IonLabel, IonItem, IonInput, IonToast } from '@ionic/vue';
import { Haptics, ImpactStyle } from '@capacitor/haptics'; 

const axios = inject('axios') // inject axios

const groupName = ref('');

const createGroup = () => {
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
        groupName.value = '';
      }
    }) ;
}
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
</style>

