<template>
  <ion-page>
    <ion-header>
      <ion-toolbar>
        <ion-title></ion-title>
      </ion-toolbar>
    </ion-header>

    <ion-content class="ion-padding">
      <div class="login-container">
         <!-- Logo Spin -->
        <div class="logo-spin-container">
          <img src="https://flaviomattioli.be/GroepWerk/foto/logoSpin.gif" class="logo-spin" />
        </div>
        <div class="login-titels">
          <h2 class="ion-text-center">Welcome Back!</h2>
          <p class="ion-text-center">Sign in to access your account.</p>
        </div>
        <ion-item>
          <ion-icon name="person" slot="start"></ion-icon>
          <ion-label position="floating">Gebruikersnaam</ion-label>
          <ion-input type="text" v-model="username"></ion-input>
        </ion-item>
        <ion-item>
          <ion-icon name="lock-closed" slot="start"></ion-icon>
          <ion-label position="floating">Wachtwoord</ion-label>
          <ion-input type="password" v-model="password"></ion-input>
        </ion-item>
        <ion-button expand="block" @click="login">Inloggen</ion-button>
        <ion-text color="danger" v-if="loginError" class="ion-padding">{{ loginError }}</ion-text>
        <p class="ion-text-center">
          <a href="#">Wachtwoord vergeten?</a>
        </p>
        <p class="ion-text-center">
          Nieuw lid? <a href="#">Registreer nu</a>
        </p>
      </div>
    </ion-content>
  </ion-page>
</template>


<script setup>
import { ref, inject } from 'vue';
import { IonPage, IonHeader, IonToolbar, IonTitle, IonContent, IonItem, IonLabel, IonInput, IonButton, IonText, IonIcon } from '@ionic/vue';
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
        router.push('/tabs/groepenoverzicht');
      } else {
        loginError.value = 'Fout wachtwoord of gebruikersnaam.';
      }
    } else {
      throw new Error('Inloggen mislukt.');
    }
  } catch (error) {
    console.error('Login error:', error);
    loginError.value = 'Er is een fout opgetreden bij het inloggen.';
  }
};
</script>

<style scoped>
@import '../css/LoginMakeover.scss';
</style>
