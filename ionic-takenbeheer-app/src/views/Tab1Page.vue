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
          <ion-input v-model="groupName" required></ion-input>
        </ion-item>
        <ion-button expand="block" @click="createGroup">Create</ion-button>
      </div>
    </ion-content>
  </ion-page>
</template>

<script setup>
import { IonPage, IonHeader, IonToolbar, IonTitle, IonContent } from '@ionic/vue';
</script>
