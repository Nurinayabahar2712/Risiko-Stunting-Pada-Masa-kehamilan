<template>
  <footer class="footer">
    <div class="footer-container">
      <div class="footer-title">PROFIL</div>
      
      <div class="contact-info">
        <div class="info-item">
          <svg class="icon" viewBox="0 0 24 24">
            <path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.11-.27 11.36 11.36 0 003.55.57 1 1 0 011 1V20a1 1 0 01-1 1A16 16 0 014 5a1 1 0 011-1h3.5a1 1 0 011 1 11.36 11.36 0 00.57 3.55 1 1 0 01-.27 1.11l-2.18 2.13z"/>
          </svg>
          <span>{{ phoneNumber }}</span>
        </div>

        <div class="info-item">
          <svg class="icon" viewBox="0 0 24 24">
            <path d="M12 2C8.13 2 5 5.13 5 9c0 4.15 2.69 7.73 6.47 10.54L12 21l.53-.46C16.31 16.73 19 13.15 19 9c0-3.87-3.13-7-7-7zM12 14.5c-1.1 0-2-.9-2-2s.9-2 2-2 2 .9 2 2-.9 2-2 2z"/>
          </svg>
          <span>{{ address }}</span>
        </div>

        <a :href="instagramUrl" target="_blank" rel="noopener noreferrer" class="social-link">
          <div class="info-item">
            <svg class="icon" viewBox="0 0 24 24">
              <path d="M7.5 2h9A5.5 5.5 0 0122 7.5v9a5.5 5.5 0 01-5.5 5.5h-9A5.5 5.5 0 012 16.5v-9A5.5 5.5 0 017.5 2zm5.25 6.75a1.75 1.75 0 10-3.5 0 1.75 1.75 0 003.5 0zm-5.5 9.75h11.5v-1.5a4.5 4.5 0 00-9 0v1.5z"/>
            </svg>
            <span>{{ instagramHandle }}</span>
          </div>
        </a>

        <a :href="facebookUrl" target="_blank" rel="noopener noreferrer" class="social-link">
          <div class="info-item">
            <svg class="icon" viewBox="0 0 24 24">
              <path d="M22 12a10 10 0 10-17.32 7.41c.1.11.2.2.31.29V15.6h-2v-3h2v-2.3c0-2.05 1.22-3.2 3.09-3.2.9 0 1.84.16 1.84.16v2h-1.04c-1.03 0-1.35.64-1.35 1.29v1.55h2.29l-.37 3h-1.92v4.1a10 10 0 0012-9.9z"/>
            </svg>
            <span>{{ facebookHandle }}</span>
          </div>
        </a>
      </div>

      <div class="map-container">
        <!-- Reusing an external map with specified ID -->
        <div v-if="useExternalMap" :id="externalMapId"></div>
        
        <!-- Fallback if external map ID is not specified -->
        <iframe 
          v-else
          width="100%" 
          height="100%" 
          frameborder="0" 
          style="border:0" 
          :src="mapEmbedUrl" 
          allowfullscreen>
        </iframe>
      </div>

      <div class="footer-bottom">
        &copy; {{ currentYear }} {{ companyName }}. 
      </div>
    </div>
  </footer>
</template>

<script>
export default {
  name: 'AppFooter',
  
  props: {
    phoneNumber: {
      type: String,
      default: '00000'
    },
    address: {
      type: String,
      default: 'Jl. Jendral Sudirman No.107, Parepare'
    },
    instagramHandle: {
      type: String,
      default: '@dppkbkotaparepare'
    },
    instagramUrl: {
      type: String,
      default: 'https://www.instagram.com/dppkbkotaparepare?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw=='
    },
    facebookHandle: {
      type: String,
      default: '@dppkb'
    },
    facebookUrl: {
      type: String,
      default: 'https://www.facebook.com/share/1BeWAWpAfv/'
    },
    companyName: {
      type: String,
      default: 'DPPKB Kota Parepare'
    },
    mapLocation: {
      type: String,
      default: 'Jl. Jendral Sudirman No.107, Parepare, Sulawesi Selatan, Indonesia'
    },
    mapCenter: {
      type: Object,
      default: () => ({lat: -4.1234, lng: 119.7890}, 11) // Default coordinates for Parepare (approximate)
    },
    // External map ID prop
    externalMapId: {
      type: String,
      default: ''
    }
  },

  computed: {
    currentYear() {
      return new Date().getFullYear();
    },
    
    mapEmbedUrl() {
      // Menggunakan OpenStreetMap sebagai fallback
      const zoom = 0.01;
      const bbox = `${this.mapCenter.lng - zoom},${this.mapCenter.lat - zoom},${this.mapCenter.lng + zoom},${this.mapCenter.lat + zoom}`;
      const marker = `${this.mapCenter.lat},${this.mapCenter.lng}`;
      
      return `https://www.openstreetmap.org/export/embed.html?bbox=${bbox}&layer=mapnik&marker=${marker}`;
    },
    
    useExternalMap() {
      return this.externalMapId !== '';
    }
  },
  
  mounted() {
    // Jika menggunakan peta eksternal, pindahkan elemen dengan ID tersebut ke dalam footer
    if (this.useExternalMap) {
      this.moveExternalMapToFooter();
    }
  },
  
  methods: {
    moveExternalMapToFooter() {
      // Cari elemen peta dengan ID yang ditentukan
      const externalMap = document.getElementById(this.externalMapId);
      
      if (externalMap) {
        // Dapatkan elemen kontainer di footer
        const mapContainer = this.$el.querySelector('.map-container');
        
        // Kosongkan kontainer peta terlebih dahulu
        mapContainer.innerHTML = '';
        
        // Pindahkan elemen peta ke dalam footer
        mapContainer.appendChild(externalMap);
        
        // Set style untuk memastikan peta mengisi kontainer
        externalMap.style.width = '100%';
        externalMap.style.height = '100%'; 
        
        console.log(`Map with ID ${this.externalMapId} successfully moved to footer`);
      } else {
        console.error(`External map with ID ${this.externalMapId} not found in DOM`);
      }
    }
  }
}
</script>

<style scoped>
.footer {
  background-color: #071556;
  color: white;
  width: 100%;
}

.footer-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 20px;
}

.footer-title {
  text-align: center;
  padding: 10px 0;
  font-weight: bold;
  font-size: 1.5rem;
  border-bottom: 1px solid rgba(255, 255, 255, 0.2);
  margin-bottom: 20px;
}

.contact-info {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-around;
  margin-bottom: 20px;
}

.info-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  margin: 10px;
  min-width: 150px;
}

.icon {
  width: 40px;
  height: 40px;
  margin-bottom: 10px;
  fill: white;
}

.social-link {
  color: white;
  text-decoration: none;
}

.map-container {
  height: 250px;
  width: 100%;
  background-color: #e0e0e0;
  border-radius: 8px;
  overflow: hidden;
  margin-bottom: 20px;
}

.footer-bottom {
  text-align: center;
  padding-top: 20px;
  border-top: 1px solid rgba(255, 255, 255, 0.2);
  font-size: 0.9rem;
}

@media (max-width: 768px) {
  .contact-info {
    flex-direction: column;
    align-items: center;
  }
  .info-item {
    margin: 15px 0;
  }
}
</style>