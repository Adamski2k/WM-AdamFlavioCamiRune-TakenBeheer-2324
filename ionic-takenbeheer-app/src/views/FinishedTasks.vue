<template>
    <ion-page>
        <ion-header>
        <ion-toolbar>
            <ion-title>Finished tasks per gebruiker</ion-title>
        </ion-toolbar>
        </ion-header>

        <ion-content :fullscreen="true">
            <ion-list>
            <ion-item v-for="taak in taken" :key="taak.task_id">
                <ion-label>{{ taak.taskname }}</ion-label>
            </ion-item>
            </ion-list>
        </ion-content>
    </ion-page>
</template>

<script setup>
import { ref } from 'vue';
import { IonPage, IonHeader, IonToolbar, IonTitle, IonContent, IonList, IonItem, onIonViewWillEnter, IonLabel } from '@ionic/vue';
import axios from 'axios';

const taken = ref([]);

const getTasks = () => {
    console.log("Ophalen van alle taken...");

    axios.get('https://flaviomattioli.be/GroepWerk/getTasksTakenoverzicht.php')
    .then(response => {
        if (response.status === 200 && response.data) {
        taken.value = response.data.data;
        } else {
        console.error('Fout bij het ophalen van taken:', response.status);
        }
    })
    .catch(error => console.error('Fout bij het ophalen van taken:', error));
};

onIonViewWillEnter(getTasks);
</script>
