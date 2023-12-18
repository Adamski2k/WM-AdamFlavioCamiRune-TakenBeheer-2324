<template>
  <ion-page>
    <ion-header>
      <ion-toolbar>
        <ion-title>Taken</ion-title>
      </ion-toolbar>
    </ion-header>
    <ion-content :fullscreen="true">
      <ion-header collapse="condense">
        <ion-toolbar>
          <ion-title size="large">Taken</ion-title>
        </ion-toolbar>
      </ion-header>

      <!-- Knop voor het ophalen van groepen -->
      <ion-button class="buttons" @click="getTaken">Ophalen gegevens taken</ion-button>

      <!-- Lijst van groepen -->
      <ion-list>
        <ion-label class="labels">Taken</ion-label>
        <ion-item v-for="taak in taken" :key="taak.taskname">
          <ion-row class="align-items-stretch">
            <ion-col size="auto" class="center-content">
              <ion-label>{{ taak.taskname }}</ion-label>
            </ion-col>
            <ion-col size="auto" class="center-content">
              <ion-select class="dropdown" placeholder="Select User" v-model="taak.selectedUser">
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
  import { IonPage, IonHeader, IonToolbar, IonTitle, IonContent, IonList, IonLabel, IonItem, IonButton } from '@ionic/vue';
</script>
  