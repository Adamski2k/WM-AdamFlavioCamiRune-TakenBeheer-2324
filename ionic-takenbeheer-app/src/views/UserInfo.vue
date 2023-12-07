<template>
  <IonPage>
    <IonHeader>
      <IonToolbar>
        <IonTitle>User Information</IonTitle>
      </IonToolbar>
    </IonHeader>

    <IonContent class="ion-padding ion-text-center" style="height: 100%; display: flex; flex-direction: column; justify-content: center; align-items: center;">
      <!-- Toon de geüploade profielfoto -->
      <img v-if="profileImage" class="profile-image" :src="profileImage" alt="" />

      <IonTitle size="large">{{ username }}</IonTitle>

      <!-- Input voor het uploaden van profielfoto -->
      <input type="file" accept="image/*" @change="handleFileUpload" capture="camera" />
    </IonContent>
  </IonPage>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { IonPage, IonHeader, IonToolbar, IonTitle, IonContent } from '@ionic/vue';

const username = ref("");
const profileImage = ref(null);

onMounted(() => {
  // Retrieve username from localStorage
  const storedUsername = localStorage.getItem("username");

  // Check if storedUsername exists
  if (storedUsername) {
    // Set the username property
    username.value = storedUsername;
  } else {
    // Handle the case where storedUsername is not available
    console.error("Username not found in localStorage");
  }
});

const handleFileUpload = (event) => {
  const file = event.target.files[0];

  if (file) {
    const reader = new FileReader();
    reader.onload = () => {
      const img = new Image();
      img.onload = function () {
        // Controleer of de afbeelding voldoet aan de vereiste afmetingen
        if (img.width <= 250 && img.height <= 250) {
          // Als de afbeelding voldoet aan de vereiste afmetingen, gebruik deze direct
          profileImage.value = reader.result;
        } else {
          // Als de afbeelding de vereiste afmetingen overschrijdt, pas de grootte aan
          const canvas = document.createElement('canvas');
          const ctx = canvas.getContext('2d');
          
          if (img.width > img.height) {
            // Als de breedte groter is dan de hoogte
            canvas.width = 250;
            canvas.height = (250 / img.width) * img.height;
          } else {
            // Als de hoogte groter is dan de breedte of gelijk is
            canvas.width = (250 / img.height) * img.width;
            canvas.height = 250;
          }

          ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
          profileImage.value = canvas.toDataURL('image/jpeg'); // Je kunt ook 'image/png' gebruiken
        }
      };
      img.src = reader.result;
    };
    reader.readAsDataURL(file);
  }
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
  margin-bottom: 10px; /* Voeg wat ruimte toe tussen de afbeelding en de gebruikersnaam */
}

html, body {
  height: 100%;
  margin: 0;
  padding: 0;
}
</style>
