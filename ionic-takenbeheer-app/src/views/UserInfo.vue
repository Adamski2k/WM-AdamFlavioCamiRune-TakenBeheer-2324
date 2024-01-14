<template>
    <IonPage>
    <IonHeader>
      <IonToolbar>
        <IonTitle>User Info</IonTitle>
      </IonToolbar>
    </IonHeader>

    <IonContent class="ion-padding ion-text-center">
      <!-- Toon de geüploade profielfoto of de standaardfoto -->
      <img v-if="profileImage" class="profile-image" :src="profileImage" alt="" />
      <img v-else class="profile-image" src="https://flaviomattioli.be/GroepWerk/defaultpfp.png" alt="Default Profile" />

      <IonTitle size="large">{{ username }}</IonTitle>

      <!-- Nieuwe foto maken of kiezen -->
      <IonButton @click="openCamera">Nieuwe foto</IonButton>
    </IonContent>
  </IonPage>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { IonPage, IonHeader, IonToolbar, IonTitle, IonContent, IonButton } from '@ionic/vue';
import { Camera, CameraResultType } from '@capacitor/camera';
import { Dialog } from '@capacitor/dialog'; // Import Dialog module

const username = ref("");
const profileImage = ref(null);

onMounted(() => {
  const storedUsername = localStorage.getItem("username");

  if (storedUsername) {
    username.value = storedUsername;
    fetchProfileImage(username.value);
  } else {
    console.error("Username not found in localStorage");
  }
});

const openCamera = async () => {
  try {
    // Show confirmation dialog before opening the camera
    const confirmResult = await Dialog.confirm({
      title: 'Foto veranderen?',
      message: 'Wil je de foto veranderen?',
      okButtonTitle: 'Ja',
      cancelButtonTitle: 'Nee'     
    });

    if (!confirmResult.value) {
      return; // User canceled the operation
    }

    const image = await Camera.getPhoto({
      quality: 90,
      allowEditing: false,
      resultType: CameraResultType.DataUrl,
    });

    profileImage.value = image.dataUrl;

    console.log("start upload");
    uploadImageToServer(profileImage.value);
  } catch (error) {
    console.error('Error capturing photo from camera:', error);
  }
};

const uploadImageToServer = async (imageData) => {
  const username = localStorage.getItem('username');
  console.log("upload");

  try {
    const response = await fetch('https://flaviomattioli.be/GroepWerk/uploadpfp.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({
        username: username,
        pfp: imageData,
      }),
    });

    const data = await response.json();
    if (data.status === 'success') {
      console.log('Afbeelding succesvol geüpload naar de server');
    } else {
      console.error('Fout bij het uploaden van de afbeelding naar de server:', data.error);
    }
  } catch (error) {
    console.error('Fout bij het communiceren met de server:', error);
  }
  console.log("end");
};

const fetchProfileImage = (username) => {
  // Haal de profielfoto op van de server
  fetch(`https://flaviomattioli.be/GroepWerk/getpfp.php?username=${username}`)
    .then(response => response.json())
    .then(data => {
      if (data.status === 'success') {
        // Als de profielfoto succesvol is opgehaald, laad deze
        profileImage.value = data.image;
      } else {
        // Als er een fout is opgetreden bij het ophalen van de profielfoto, gebruik de standaardfoto
        profileImage.value = 'https://flaviomattioli.be/GroepWerk/foto/defaultpfp.png';
      }
    })
    .catch(error => {
      console.error('Fout bij het ophalen van de profielfoto:', error);
      // Als er een fout optreedt, gebruik de standaardfoto
      profileImage.value = 'https://flaviomattioli.be/GroepWerk/foto/defaultpfp.png';
    });
};
</script>

<style scoped>
@import '../css/UserInfo.scss';
</style>
