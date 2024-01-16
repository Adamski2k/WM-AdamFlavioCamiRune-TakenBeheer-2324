<template>
  <ion-page>
    <ion-content class="ion-padding">
      <ion-grid>
        <ion-row class="ion-justify-content-center">
          <ion-col size-md="6" size-lg="5" size-xs="12">
            <!-- Logo Spin -->
            <div class="logo-spin-container">
              <img src="https://flaviomattioli.be/GroepWerk/foto/logoSpin.gif" class="logo-spin" />
            </div>
            <ion-text class="ion-text-center welcome-text-container">
              <img src="https://flaviomattioli.be/GroepWerk/foto/Takenbeheer.png" class="img-margin"/>
              <ion-label class="welcome-title">
                Welcome Back!
              </ion-label>
              <ion-label class="welcome-message">
                Sign in to access your account.
              </ion-label>
            </ion-text>
            <ion-item>
              <ion-icon :icon="icons.person" slot="start"></ion-icon>
              <ion-label position="floating">Gebruikersnaam</ion-label>
              <ion-input type="text" v-model="username"></ion-input>
            </ion-item>
            <ion-item>
              <ion-icon :icon="icons.lockClosed" slot="start"></ion-icon>
              <ion-label position="floating">Wachtwoord</ion-label>
              <ion-input type="password" v-model="password"></ion-input>
            </ion-item>
            <ion-button expand="block" @click="login">Inloggen</ion-button>
            <ion-text color="danger" v-if="loginError" class="ion-padding">{{ loginError }}</ion-text>
            <ion-row>
              <ion-col class="ion-text-center">
                <ion-button fill="clear" href="#">Wachtwoord vergeten?</ion-button>
              </ion-col>
            </ion-row>
            <ion-row>
              <ion-col class="register-container">
                <div class="register-text">Nieuw lid?</div>
                <ion-button fill="clear" href="#">Registreer nu</ion-button>
              </ion-col>
            </ion-row>
          </ion-col>
        </ion-row>
      </ion-grid>
    </ion-content>
  </ion-page>
</template>

<script setup>
import { ref, inject } from 'vue';
import { IonPage, IonCol, IonRow, IonGrid, IonContent, IonItem, IonLabel, IonInput, IonButton, IonText, IonIcon } from '@ionic/vue';
import * as icons from 'ionicons/icons';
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
