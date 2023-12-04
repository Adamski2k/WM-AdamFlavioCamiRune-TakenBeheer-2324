<template>
  <ion-page>
    <ion-header>
      <ion-toolbar>
        <ion-title>Login</ion-title>
      </ion-toolbar>
    </ion-header>

    <ion-content>
      <ion-item>
        <ion-label position="floating">Username</ion-label>
        <ion-input type="text" v-model="username"></ion-input>
      </ion-item>
      <ion-item>
        <ion-label position="floating">Password</ion-label>
        <ion-input type="password" v-model="password"></ion-input>
      </ion-item>
      <ion-button expand="block" @click="login">Login</ion-button>
      <ion-text color="danger" v-if="loginError">{{ loginError }}</ion-text>
    </ion-content>
  </ion-page>
</template>

<script setup>
import { ref, inject } from 'vue';
import { IonPage, IonHeader, IonToolbar, IonTitle, IonContent, IonItem, IonLabel, IonInput, IonButton, IonText } from '@ionic/vue';
import { useRouter } from 'vue-router';

const axios = inject('axios');
const router = useRouter();
const username = ref('');
const password = ref('');
const loginError = ref('');

const login = async () => {
  try {
    const response = await axios.post('https://flaviomattioli.be/GroepWerk/login.php', {
      username: username.value,
      password: password.value
    });

    if (response.status === 200) {
      if (response.data.authenticated) {
        localStorage.setItem('username', username.value);
        router.push('/groepenoverzicht');
      } else {
        loginError.value = 'Fout wachtwoord of gebruikersnaam';
      }
    } else {
      throw new Error('Inloggen mislukt');
    }
  } catch (error) {
    console.error('Login error:', error);
    loginError.value = 'Er is een fout opgetreden bij het inloggen';
  }
};
</script>
