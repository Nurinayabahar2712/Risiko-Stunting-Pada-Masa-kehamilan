<template>
  <div class="bg-[#FAFAFA] min-h-screen">
  <div class="bg-white shadow-md px-6 py-2 flex flex-col md:flex-row items-center justify-between gap-4 mb-8 sticky">
     <a href="/">
    <img src="/logo.png" alt="Logo" class="h-10 w-10 object-contain cursor-pointer" />
  </a>
  <div class="flex items-center gap-2 w-full md:w-auto">
    <label for="topik" class="text-sm text-[#37347E] font-medium">Pilih Topik:</label>
    <select
      id="topik"
      v-model="selectedTopik"
      class="border border-[#37347E] text-[#37347E] bg-white rounded-md px-4 py-1 focus:outline-none focus:ring-2 focus:ring-[#37347E] transition duration-150 w-full md:w-auto"
    >
      <option value="" disabled selected>Pilih Topik Edukasi</option>
      <option v-for="topik in daftarTopik" :key="topik" :value="topik">
        {{ topik }}
      </option>
    </select>
  </div>
</div>

  <!-- Gambar dan teks di bawah dropdown -->
  <div v-if="!selectedTopik" class="flex flex-col items-center my-5">
    <img
      src="/tampilan bumil.png"
      class="w-200 h-auto transition-transform duration-200 hover:scale-105"
    />
   <p class="text-[#37347E] font-semibold text-2xl">IBU HAMIL</p>
  </div>

  <!-- Konten berdasarkan topik yang dipilih -->

  <!-- Perlu Diperhatikan -->
  <div
    v-if="selectedTopik === 'Usia Kehamilan 1-3 Bulan (Trimester 1)'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <img
        src="/mual.png"
        alt="ASI"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-1 transition-transform duration-200 hover:scale-105"
      />
      <div
        class="px-4 text-center md:text-right order-2 md:order-2 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">YANG AKAN DIALAMI IBU</h2>
        <p>
          Gejala yang umum dialami selama kehamilan awal termasuk mual, muntah, dan mudah lelah. Pada masa ini, ibu juga rentan mengalami keguguran. Selain itu, berat badan biasanya meningkat sekitar 1-3 kg, sesuai dengan grafik peningkatan berat badan yang telah ditentukan.
</p>
      </div>
    </div>
  </div>

  <div
    v-if="selectedTopik === 'Usia Kehamilan 1-3 Bulan (Trimester 1)'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <div
        class="px-4 text-center md:text-left order-2 md:order-1 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">YANG AKAN DIALAMI BAYI</h2>
        <p>
        Pada masa ini, bayi akan tumbuh dari panjang 0,64 cm, kira-kira sebesar biji beras, hingga mencapai 10 cm dengan berat sekitar 28 gram, seukuran jeruk nipis. Selama periode ini, bagian tubuh bayi, termasuk otak, mulai terbentuk.
        </p>
      </div>
      <img
        src="/bayi1.png"
        alt="ASI"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-2 transition-transform duration-200 hover:scale-105"
      />
    </div>
  </div>

  <div
    v-if="selectedTopik === 'Usia Kehamilan 1-3 Bulan (Trimester 1)'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <img
        src="/periksa bumil.png"
        alt="Cuci Tangan"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-1 transition-transform duration-200 hover:scale-105"
      />
      <div
        class="px-4 text-center md:text-right order-2 md:order-2 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">YANG HARUS DI LAKUKAN</h2>
        <p>
Penting bagi ibu hamil untuk memeriksakan kehamilan ke dokter setidaknya sekali, termasuk melakukan USG dan pemeriksaan laboratorium lengkap. Ibu disarankan untuk makan dengan porsi lebih kecil tapi sering, terbagi dalam tiga makanan utama dan dua makanan selingan. Mengonsumsi Tablet Tambah Darah (TTD) atau multivitamin setiap hari juga sangat dianjurkan. Selain itu, ibu perlu mengenali dan memeriksa tanda bahaya; jika mengalami tanda-tanda tersebut, segera pergi ke fasilitas pelayanan kesehatan. Hal ini dilakukan untuk memastikan kesehatan ibu dan perkembangan bayi, serta agar dapat dirawat dengan segera jika ditemukan kondisi yang membahayakan ibu atau bayi.
        </p>
      </div>
    </div>
  </div>

  <div
    v-if="selectedTopik === 'Usia Kehamilan 1-3 Bulan (Trimester 1)'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <div
        class="px-4 text-center md:text-left order-2 md:order-1 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">TANDA BAHAYA TRIMESTER 1</h2>
        <p>
Tanda bahaya pada trimester pertama kehamilan meliputi demam tinggi, nyeri perut hebat, mual dan muntah yang parah, perdarahan, serta sakit saat berkemih atau keluarnya keputihan dan gatal di daerah kemaluan. Masalah lain yang perlu diperhatikan adalah batuk yang berlangsung lebih dari dua minggu, demam disertai menggigil dan berkeringat—terutama jika ibu berada di daerah endemis malaria, yang bisa menunjukkan gejala penyakit malaria. Selain itu, diare berulang, jantung berdebar-debar atau nyeri di dada, serta kesulitan tidur dan kecemasan berlebihan juga merupakan kondisi yang harus diwaspadai.
        </p>
      </div>
      <img
        src="/bahaya bumil.png"
        alt="ASI"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-2 transition-transform duration-200 hover:scale-105"
      />
    </div>
  </div>

  <div
    v-if="selectedTopik === 'Usia Kehamilan 1-3 Bulan (Trimester 1)'"
    class="w-full flex justify-center my-10"
  >
    <div
  class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
>
  <img
    src="/kesehatan jiwa.png"
    alt="Cuci Tangan"
    class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-1 transition-transform duration-200 hover:scale-105"
  />
  <div
    class="px-4 text-center md:text-right order-2 md:order-2 text-[#37347E]"
  >
    <h2 class="text-3xl font-bold mb-4">KESEHATAN JIWA IBU HAMIL</h2>
    <p class="mb-4">
      Selama kehamilan, ibu dapat mengalami berbagai gejolak emosi seperti mudah sedih, marah, stres, cemas, dan depresi, yang dapat memengaruhi kesehatan fisik dan emosionalnya serta perkembangan bayi dalam kandungan. Penting untuk mengenali gejala gangguan kesehatan jiwa agar ibu mendapatkan perawatan yang tepat, seperti ketegangan mental berupa kecemasan berlebihan, ketegangan fisik seperti gelisah dan sakit kepala, serta gejala fisik lainnya seperti berdebar, berkeringat, dan sesak napas. Ibu juga mungkin merasa lelah berkepanjangan tetapi kesulitan tidur, mudah tersinggung, dan mengalami perubahan hubungan dengan suami.
    </p>
    <p>
      Untuk menjaga kesehatan jiwa selama kehamilan, ibu membutuhkan dukungan dari suami dan keluarga. Langkah-langkah yang dapat diambil meliputi tidur yang cukup, mengonsumsi makanan bergizi, serta melakukan pemeriksaan kesehatan jiwa di Puskesmas atau fasilitas kesehatan. Suami atau anggota keluarga harus mendampingi, memberikan perhatian, dan bantuan yang dibutuhkan. Kesehatan jiwa yang baik selama kehamilan adalah kunci untuk proses melahirkan yang sehat, serta awal yang baik bagi kesehatan fisik dan mental ibu dan bayi.
    </p>
  </div>
</div>
</div>

  <!-- Usia Kehamilan 4-6 Bulan (Trimester 2) -->
  <div
    v-if="selectedTopik === 'Usia Kehamilan 4-6 Bulan (Trimester 2)'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <img
        src="/berat badan.png"
        alt="Cuci Tangan"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-1 transition-transform duration-200 hover:scale-105"
      />
      <div
        class="px-4 text-center md:text-right order-2 md:order-2 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">YANG AKAN DIALAMI IBU</h2>
        <p>
Pada awal kehamilan, gejala yang dirasakan oleh ibu mulai berkurang. Kenaikan berat badan yang terjadi biasanya sesuai dengan status gizi ibu sebelum hamil, yaitu sekitar 4 hingga 8 kg. Selain itu, ibu mulai merasakan gerakan bayi, seperti menendang, pada usia kehamilan sekitar 5 bulan.
        </p>
      </div>
    </div>
  </div>

  <div
    v-if="selectedTopik === 'Usia Kehamilan 4-6 Bulan (Trimester 2)'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <div
        class="px-4 text-center md:text-left order-2 md:order-1 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">YANG AKAN DI ALAMI BAYI</h2>
        <p>
Fungsi organ dan tubuh bayi terus berkembang selama masa ini. Bayi akan tumbuh dari panjang 12,5 cm, kira-kira sebesar apel, hingga mencapai 34 cm dengan berat sekitar 1000 gram, seukuran jagung, di akhir bulan ke-6.
       </p>
      </div>
      <img
        src="/bayi1.png"
        alt="ASI"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-2 transition-transform duration-200 hover:scale-105"
      />
    </div>
  </div>

<div
    v-if="selectedTopik === 'Usia Kehamilan 4-6 Bulan (Trimester 2)'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <img
        src="/periksa bumil.png"
        alt="Cuci Tangan"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-1 transition-transform duration-200 hover:scale-105"
      />
      <div
        class="px-4 text-center md:text-right order-2 md:order-2 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">YANG HARUS DILAKUKAN</h2>
        <p>
Ibu hamil disarankan untuk memeriksakan kehamilan ke dokter atau bidan setidaknya dua kali. Penting juga untuk memantau gerak bayi dan mengatur pola makan dengan porsi lebih kecil namun sering, terbagi dalam tiga makanan utama dan 1-2 kudapan setiap hari. Mengonsumsi Tablet Tambah Darah (TTD) atau multivitamin setiap hari selama kehamilan sangat dianjurkan. Ibu perlu mengenali dan memeriksa tanda bahaya; jika mengalami tanda-tanda tersebut, segera pergi ke fasilitas pelayanan kesehatan. Selain itu, mulai merencanakan proses melahirkan melalui diskusi dengan tenaga kesehatan juga penting. Hal ini dilakukan untuk memastikan ibu tetap sehat dan pertumbuhan bayi sesuai tahapannya, serta agar ibu dan keluarga memiliki perencanaan yang matang untuk kelahiran.
        </p>
      </div>
    </div>
  </div>

  <div
    v-if="selectedTopik === 'Usia Kehamilan 4-6 Bulan (Trimester 2)'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <div
        class="px-4 text-center md:text-left order-2 md:order-1 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">TANDA BAHAYA TRIMESTER 2</h2>
        <p>
Tanda bahaya pada trimester kedua kehamilan meliputi beberapa gejala yang perlu diwaspadai. Ibu hamil harus memperhatikan jika mengalami demam tinggi, muntah darah, napas pendek, atau jantung berdebar kencang. Selain itu, nyeri perut hebat, pandangan kabur, dan perdarahan juga merupakan tanda yang perlu diwaspadai. Perdarahan atau keluarnya cairan dari jalan lahir yang sangat banyak atau berbau, pusing, serta sakit kepala berat juga harus menjadi perhatian. Jika mengalami salah satu atau beberapa gejala ini, segera hubungi tenaga kesehatan untuk mendapatkan perhatian medis.
       </p>
      </div>
      <img
        src="/bahaya bumil.png"
        alt="ASI"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-2 transition-transform duration-200 hover:scale-105"
      />
    </div>
  </div>




  <!--  Usia Kehamilan 7-9 Bulan (Trimester 3) -->
  <div
    v-if="selectedTopik === ' Usia Kehamilan 7-9 Bulan (Trimester 3)'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <img
        src="/tidur bumil.png"
        alt="Cuci Tangan"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-1 transition-transform duration-200 hover:scale-105"
      />
      <div
        class="px-4 text-center md:text-right order-2 md:order-2 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">YANG AKAN DIALAMI IBU</h2>
        <p>
         Ibu hamil pada trimester ketiga sering merasa lelah, tidak nyaman, dan mengalami kesulitan tidur. Selain itu, gejala umum lainnya termasuk sering buang air kecil dan bengkak pada kaki. Kenaikan berat badan selama periode ini biasanya sesuai dengan status gizi ibu sebelum hamil, yaitu sekitar 4 hingga 8 kg.
                </p>
      </div>
    </div>
  </div>

  <div
    v-if="selectedTopik === ' Usia Kehamilan 7-9 Bulan (Trimester 3)'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <div
        class="px-4 text-center md:text-left order-2 md:order-1 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">YANG AKAN DIALAMI BAYI</h2>
        <p>
Pada akhir trimester ketiga, perkembangan fungsi organ dan tubuh bayi memasuki tahap akhir, sehingga bayi siap dilahirkan. Selama periode ini, bayi akan tumbuh dari panjang 40 cm dan berat sekitar 1300 gram, yang kira-kira seukuran buah pepaya, hingga mencapai panjang paling sedikit 48 cm dan berat antara 2500 hingga 3999 gram, seukuran buah semangka.
        </p>
      </div>
      <img
        src="/bayi1.png"
        alt="ASI"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-2 transition-transform duration-200 hover:scale-105"
      />
    </div>
  </div>

  <div
    v-if="selectedTopik === ' Usia Kehamilan 7-9 Bulan (Trimester 3)'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <img
        src="/periksa bumil.png"
        alt="Cuci Tangan"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-1 transition-transform duration-200 hover:scale-105"
      />
      <div
        class="px-4 text-center md:text-right order-2 md:order-2 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">YANG HARUS DILAKUKAN</h2>
        <p>
Ibu hamil disarankan untuk memeriksakan kehamilan paling sedikit tiga kali, dengan salah satunya dilakukan oleh dokter, termasuk pemeriksaan USG dan laboratorium. Penting juga untuk mengatur pola makan dengan porsi yang lebih kecil tetapi sering, terbagi dalam tiga makanan utama ditambah 1-2 kudapan setiap hari, seperti pada trimester kedua. Ibu perlu mengonsumsi Tablet Tambah Darah (TTD) atau multivitamin setiap hari selama kehamilan dan mengenali serta memeriksa tanda bahaya; jika mengalami tanda bahaya, segera pergi ke fasilitas pelayanan kesehatan. Selain itu, ibu harus mengenali tanda awal melahirkan dan tanda bahaya saat melahirkan, mempelajari proses melahirkan, serta mendiskusikan dengan tenaga kesehatan metode kontrasepsi yang akan dipilih. Penting juga untuk mempelajari Inisiasi Menyusu Dini (IMD) dan pemberian Air Susu Ibu (ASI), serta hal-hal penting terkait perawatan bayi baru lahir. Semua tindakan ini bertujuan agar ibu mendapatkan pemeriksaan menyeluruh untuk menentukan lokasi terbaik untuk melahirkan, serta agar ibu dan keluarga siap menghadapi proses kelahiran dan merawat bayi yang dilahirkan.
</p>
      </div>
    </div>
  </div>

  <div
    v-if="selectedTopik === ' Usia Kehamilan 7-9 Bulan (Trimester 3)'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <div
        class="px-4 text-center md:text-left order-2 md:order-1 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">TANDA BAHAYA TRIMESTER 3</h2>
        <p>
Gejala yang perlu diwaspadai selama kehamilan termasuk sakit kepala berat, perdarahan hebat, nyeri perut hebat di antara kontraksi, serta ketuban pecah namun tidak diikuti dengan kontraksi. Jika mengalami salah satu dari gejala ini, segera konsultasikan dengan tenaga kesehatan untuk mendapatkan penanganan yang tepat.        </p>
      </div>
      <img
        src="/bahaya bumil.png"
        alt="ASI"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-2 transition-transform duration-200 hover:scale-105"
      />
    </div>
  </div>



  <!-- Melahirkan -->
  <div
    v-if="selectedTopik === 'Melahirkan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <img
        src="/melahirkan.png"
        alt="Cuci Tangan"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-1 transition-transform duration-200 hover:scale-105"
      />
      <div
        class="px-4 text-center md:text-right order-2 md:order-2 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">YANG AKAN DIALAMI</h2>
        <p>
Ibu akan melahirkan idealnya pada usia kehamilan 38-40 minggu. Ketika proses melahirkan dimulai, ibu akan mengalami pembukaan jalan lahir, keluarnya lendir bercampur darah, serta merasakan mulas yang teratur, yang semakin sering dan semakin lama. Semua ini adalah tanda bahwa tubuh sedang mempersiapkan untuk melahirkan.
        </p>
      </div>
    </div>
  </div>

  <div
    v-if="selectedTopik === 'Melahirkan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <div
        class="px-4 text-center md:text-left order-2 md:order-1 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">YANG HARUS DILAKUKAN</h2>
        <p>
Ibu yang merasakan tanda awal melahirkan harus segera pergi ke Puskesmas atau fasilitas pelayanan kesehatan sesuai dengan perencanaan melahirkan. Penting untuk mempersiapkan pendamping proses melahirkan dan barang-barang yang perlu dibawa. Jika kondisi ibu dan bayi baik, mereka akan dirawat dalam satu ruangan. Ibu dan bayi juga perlu dirawat di Puskesmas, Rumah Sakit, atau klinik bersalin paling sedikit 24 jam setelah melahirkan normal. Segera setelah melahirkan, lakukan perawatan Inisiasi Menyusu Dini (IMD) atau kontak kulit ke kulit selama minimal satu jam. Melahirkan di fasilitas pelayanan kesehatan sangat penting untuk memastikan penanganan yang tepat jika terjadi masalah. Kontak kulit ke kulit dengan bayi membantu menjaga kehangatan, membangun ikatan kasih sayang, serta mendukung keberhasilan menyusui dengan memberikan Air Susu Ibu pertama (kolostrum) untuk menjaga kekebalan tubuh bayi. Pemantauan kesehatan ibu dan bayi selama minimal 24 jam juga penting untuk mengawasi tanda bahaya.        </p>
      </div>
      <img
        src="/periksa bumil.png"
        alt="ASI"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-2 transition-transform duration-200 hover:scale-105"
      />
    </div>
  </div>

  <div
    v-if="selectedTopik === 'Melahirkan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <img
        src="/mual.png"
        alt="Cuci Tangan"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-1 transition-transform duration-200 hover:scale-105"
      />
      <div
        class="px-4 text-center md:text-right order-2 md:order-2 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">TANDA AWAL PROSES MELAHIRKAN</h2>
        <p>
Keluar lendir bercampur darah dari jalan lahir atau keluarnya cairan ketuban dari jalan lahir adalah tanda awal proses melahirkan. Selain itu, ibu juga akan merasakan perut mulas-mulas yang teratur, yang semakin sering dan semakin kuat. Gejala-gejala ini menandakan bahwa tubuh sedang bersiap untuk melahirkan, dan penting untuk segera pergi ke fasilitas kesehatan untuk mendapatkan perawatan yang tepat.
        </p>
      </div>
    </div>
  </div>
   <div
    v-if="selectedTopik === 'Melahirkan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <div
        class="px-4 text-center md:text-left order-2 md:order-1 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">TANDA BAHAYA PADA PROSES MELAHIRKAN</h2>
        <p>
Tanda bahaya pada proses melahirkan meliputi beberapa gejala yang perlu diperhatikan. Ibu harus waspada jika air ketuban berwarna hijau dan berbau, atau jika merasa gelisah dan mengalami kesakitan yang hebat. Jika ibu tidak kuat mengejan, mengalami perdarahan lewat jalan lahir, atau mengalami kejang, itu juga merupakan tanda bahaya. Selain itu, jika tali pusat atau tangan bayi keluar dari jalan lahir, segera hubungi tenaga kesehatan untuk mendapatkan penanganan yang tepat.
 </p>
      </div>
      <img
        src="/bahaya pasper.png"
        alt="ASI"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-2 transition-transform duration-200 hover:scale-105"
      />
    </div>
  </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'

const daftarTopik = [
  'Usia Kehamilan 1-3 Bulan (Trimester 1)',
  'Usia Kehamilan 4-6 Bulan (Trimester 2)',
  ' Usia Kehamilan 7-9 Bulan (Trimester 3)',
   'Melahirkan',
]

const selectedTopik = ref('')
</script>

<style scoped>
.flex-shrink-0 {
  flex-shrink: 0;
}
.sticky {
  position: sticky;
  top: 0; /* Menjaga topbar tetap di atas */
  z-index: 1000; /* Pastikan di atas elemen lain */
}
</style>
