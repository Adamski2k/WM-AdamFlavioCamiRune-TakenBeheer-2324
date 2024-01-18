<template>
  <ion-page>
    <ion-tabs>
      <ion-router-outlet></ion-router-outlet>
      <ion-tab-bar slot="bottom" class="small-tab">
        <ion-tab-button class="small-tab" tab="creategroup" href="/tabs/creategroup">
          <ion-icon aria-hidden="true" :icon="addCircleOutline" />
          <ion-label>Maak Groep</ion-label>
        </ion-tab-button>

        <ion-tab-button tab="groepenoverzicht" href="/tabs/groepenoverzicht">
          <ion-icon aria-hidden="true" :icon="newspaperOutline" />
          <ion-label>Groepen Overzicht</ion-label>
        </ion-tab-button>

        <ion-tab-button tab="taken" href="/tabs/taken">
          <ion-icon aria-hidden="true" :icon="clipboardOutline" />
          <ion-label>Taken</ion-label>
        </ion-tab-button>

        <ion-tab-button tab="gemaaktetakenoverzicht" href="/tabs/GemaakteTakenOverzicht">
          <ion-icon aria-hidden="true" :icon="listOutline" />
          <ion-label>Gemaakte Taken Overzicht</ion-label>
        </ion-tab-button>

        <ion-tab-button tab="userinfo" href="/tabs/userinfo">
          <ion-icon aria-hidden="true" :icon="peopleCircleOutline" />
          <ion-label>User Info</ion-label>
        </ion-tab-button>
      </ion-tab-bar>
    </ion-tabs>
  </ion-page>
</template>

<script setup>
import { IonTabBar, IonTabButton, IonTabs, IonLabel, IonIcon, IonPage, IonRouterOutlet } from '@ionic/vue';
import { newspaperOutline, peopleCircleOutline, addCircleOutline, clipboardOutline, listOutline  } from 'ionicons/icons';
</script>

<style scoped>
@import '../css/Tabs.scss';
</style>
