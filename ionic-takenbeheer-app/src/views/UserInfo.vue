<template>
  <IonPage>
    <IonHeader>
      <IonToolbar>
        <IonTitle>User Information</IonTitle>
      </IonToolbar>
    </IonHeader>

    <IonContent class="ion-padding ion-text-center">
      <!-- Toon de geüploade profielfoto of de standaardfoto -->
      <img v-if="profileImage" class="profile-image" :src="profileImage" alt="" />
      <img v-else class="profile-image" src="https://flaviomattioli.be/GroepWerk/defaultpfp.png" alt="Default Profile" />

      <IonTitle size="large">{{ username }}</IonTitle>

      <!-- Input voor het uploaden van profielfoto -->
      <IonButton @click="openFilePicker">Kies foto</IonButton>

      <!-- Button for capturing photo using camera -->
      <IonButton @click="openCamera">Maak foto</IonButton>
    </IonContent>
  </IonPage>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { IonPage, IonHeader, IonToolbar, IonTitle, IonContent, IonButton } from '@ionic/vue';
import { Camera, CameraResultType } from '@capacitor/camera';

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

const openFilePicker = () => {
  const input = document.createElement('input');
  input.type = 'file';
  input.accept = 'image/*';
  input.addEventListener('change', (event) => {
    const file = event.target.files[0];
    processImage(file);
  });
  input.click();
};

const openCamera = async () => {
  try {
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

const processImage = (file) => {
  if (file) {
    const reader = new FileReader();
    reader.onload = () => {
      const img = new Image();
      img.onload = function () {
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');

        canvas.width = 250;
        canvas.height = 250;

        const scale = Math.min(canvas.width / img.width, canvas.height / img.height);

        const newWidth = img.width * scale;
        const newHeight = img.height * scale;

        const x = (canvas.width - newWidth) / 2;
        const y = (canvas.height - newHeight) / 2;

        ctx.drawImage(img, x, y, newWidth, newHeight);

        profileImage.value = canvas.toDataURL('image/jpeg');

        console.log("start upload");

        uploadImageToServer(profileImage.value);
      };
      img.src = reader.result;
    };
    reader.readAsDataURL(file);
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
.ion-padding {
  padding: 16px;
}

.ion-text-center {
  text-align: center;
}

.profile-image {
  max-width: 250px;
  max-height: 250px;
  border-radius: 50%;
  margin-bottom: 10px;
}

html, body {
  height: 100%;
  margin: 0;
  padding: 0;
}
</style>
