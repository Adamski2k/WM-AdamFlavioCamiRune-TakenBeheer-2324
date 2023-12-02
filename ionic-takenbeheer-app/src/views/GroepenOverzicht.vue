<template>
    <ion-page>
      <ion-header>
        <ion-toolbar>
          <ion-title>Groepen Lijst</ion-title>
        </ion-toolbar>
      </ion-header>
      <ion-content :fullscreen="true">
        <div class="ion-padding">
          <ion-list>
            <ion-item v-for="groep in groepen" :key="groep.id">
              {{ groep.naam }}
            </ion-item>
          </ion-list>
        </div>
      </ion-content>
    </ion-page>
  </template>
  
  <script>
  import { 
    IonPage, IonHeader, IonToolbar, IonTitle, IonContent, IonList, IonItem 
  } from '@ionic/vue';
  
  export default {
    components: { IonPage, IonHeader, IonToolbar, IonTitle, IonContent, IonList, IonItem },
    data() {
      return {
        groepen: [
          { id: 1, naam: 'Groep 1' },
          { id: 2, naam: 'Groep 2' },
          { id: 3, naam: 'Groep 3' }
          // Voeg meer groepen toe zoals nodig
        ]
      }
    }
  }
  </script>
  