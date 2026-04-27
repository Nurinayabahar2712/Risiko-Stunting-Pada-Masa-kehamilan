<template>
    <div class="bg-[#FAFAFA] min-h-screen">
  <!-- Topbar dengan judul dan dropdown -->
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
      src="/tampilan baduta.png"
      class="w-200 h-auto transition-transform duration-200 hover:scale-105"
    />
   <p class="text-[#37347E] font-semibold text-2xl">BAYI DI BAWAH DUA TAHUN</p>
  </div>

  <!-- Konten berdasarkan topik yang dipilih -->

  <!-- 0-6 Bulan -->
  <div
    v-if="selectedTopik === '0-6 Bulan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <img
        src="/asi.png"
        alt="ASI"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-1 transition-transform duration-200 hover:scale-105"
      />
      <div
        class="px-4 text-center md:text-right order-2 md:order-2 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">PEMBERIAN ASI EKSKLUSIF</h2>
        <p>
Selama enam bulan pertama kehidupannya, bayi hanya membutuhkan air susu ibu (ASI) sebagai sumber nutrisi utama. ASI mengandung semua zat gizi yang diperlukan untuk tumbuh kembang bayi, termasuk antibodi yang penting untuk meningkatkan daya tahan tubuh. Karena itu, pemberian ASI eksklusif tanpa tambahan makanan, minuman, air putih, obat-obatan, maupun vitamin harus ditegakkan, kecuali bila atas anjuran tenaga kesehatan. Pemberian ASI dilakukan sesering mungkin sesuai kebutuhan bayi (on demand), biasanya 8–12 kali sehari, dan penggunaan dot atau botol susu sebaiknya dihindari karena berisiko mengganggu pelekatan serta meningkatkan risiko infeksi.        </p>
      </div>
    </div>
  </div>

  <div
    v-if="selectedTopik === '0-6 Bulan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <div
        class="px-4 text-center md:text-left order-2 md:order-1 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">TEKNIK MENYUSUSI YANG BENAR</h2>
        <p>
Teknik menyusui yang tepat sangat penting untuk kenyamanan ibu dan keberhasilan pemberian ASI. Bayi perlu disusui hingga payudara terasa kosong sebelum dipindahkan ke sisi lainnya agar ia mendapatkan ASI awal dan ASI akhir yang kaya lemak. Jika bayi telah kenyang namun payudara masih terasa penuh atau kencang, ibu disarankan untuk memerah ASI dan menyimpannya. Hal ini bertujuan mencegah terjadinya mastitis (radang payudara) dan menjaga kestabilan produksi ASI.
       </p>
      </div>
      <img
        src="/teknik.png"
        alt="ASI"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-2 transition-transform duration-200 hover:scale-105"
      />
    </div>
  </div>

  <div
    v-if="selectedTopik === '0-6 Bulan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <img
        src="/menyusui.png"
        alt="Cuci Tangan"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-1 transition-transform duration-200 hover:scale-105"
      />
      <div
        class="px-4 text-center md:text-right order-2 md:order-2 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">POSISI DAN PELETAKAN MENYUSUSI</h2>
        <p>
  Agar menyusui berlangsung efektif dan tidak menimbulkan rasa sakit, posisi dan pelekatan bayi perlu diperhatikan. Kepala dan badan bayi harus membentuk garis lurus, dengan wajah menghadap langsung ke payudara dan hidung sejajar dengan puting susu. Badan bayi harus dekat ke tubuh ibu dan digendong secara utuh. Untuk pelekatan yang benar, mulut bayi terbuka lebar, dagu menyentuh payudara, bagian areola atas lebih banyak terlihat dibanding bagian bawah, dan bibir bawah bayi tampak terbuka keluar (dower). Posisi dan pelekatan yang tepat membantu bayi mendapatkan ASI secara maksimal dan mencegah puting lecet pada ibu.
      </p>
      </div>
    </div>
  </div>

  <div
    v-if="selectedTopik === '0-6 Bulan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <div
        class="px-4 text-center md:text-left order-2 md:order-1 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">CARA MEMERAH DAN MENYIMPAN ASI</h2>
        <p>
Memerah ASI dilakukan ketika payudara terasa penuh namun bayi tidak menyusu. Teknik memerah secara manual dilakukan dengan menempatkan ibu jari di atas areola dan jari telunjuk serta jari tengah di bawahnya, kemudian menekan dan melepaskan perlahan sampai ASI menetes. Setiap payudara diperah selama 3–5 menit dan bisa diulang bergantian. ASI yang diperah disimpan dalam wadah bersih yang telah disterilkan, dengan suhu dan durasi penyimpanan yang sesuai: suhu ruang maksimal 6–8 jam, kulkas 2–3 hari, dan freezer bisa hingga 6 bulan tergantung jenisnya. Hindari memanaskan ASI dengan microwave dan beri label tanggal pada wadah.
        </p>
      </div>
      <img
        src="/simpan.png"
        alt="ASI"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-2 transition-transform duration-200 hover:scale-105"
      />
    </div>
  </div>

    <div
    v-if="selectedTopik === '0-6 Bulan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <img
        src="/tumbuh kembang.png"
        alt="ASI"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-1 transition-transform duration-200 hover:scale-105"
      />
      <div
        class="px-4 text-center md:text-right order-2 md:order-2 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">PERKEMBANGAN DAN KEBUTUHAN BAYI</h2>
        <p>
Ukuran lambung bayi akan bertambah seiring waktu, sehingga frekuensi menyusu pun menyesuaikan. Di hari pertama, lambung bayi sebesar kelereng dan menyusu 5–12 kali. Di hari ke-2 hingga ke-3, frekuensi meningkat menjadi 10–12 kali karena lambung membesar seperti bola pingpong. Di minggu pertama, kapasitas lambung setara telur ayam dengan rata-rata menyusu 8 kali sehari. Saat usia satu bulan, lambung sebesar telur bebek dan menyusu 8–12 kali. Ibu harus tanggap terhadap tanda lapar bayi seperti mengisap jari, mengecap mulut, atau memutar kepala.
        </p>
      </div>
    </div>
  </div>

  <div
    v-if="selectedTopik === '0-6 Bulan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <div
        class="px-4 text-center md:text-left order-2 md:order-1 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">MEMANTAU KESEHATAN BAYI</h2>
        <p>
Selama 28 hari pertama kehidupan, bayi perlu mendapatkan layanan kesehatan secara berkala untuk mendeteksi dini masalah kesehatan. Kunjungan ke fasilitas kesehatan harus dilakukan minimal empat kali: pada 0–6 jam, 6–48 jam, hari ke-3–7, dan hari ke-8–28 setelah kelahiran. Selain itu, bayi juga harus mendapatkan imunisasi dasar lengkap sesuai usia, serta dipantau pertumbuhan dan perkembangannya setiap bulan di Posyandu. Tanda bahaya seperti demam tinggi, tidak mau menyusu, sesak napas, kejang, atau muntah hijau harus segera ditindaklanjuti ke tenaga kesehatan.
        </p>
      </div>
      <img
        src="/kesehatan bayi.png"
        alt="ASI"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-2 transition-transform duration-200 hover:scale-105"
      />
    </div>
  </div>

  <div
    v-if="selectedTopik === '0-6 Bulan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <img
        src="/peran orangtua.png"
        alt="Cuci Tangan"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-1 transition-transform duration-200 hover:scale-105"
      />
      <div
        class="px-4 text-center md:text-right order-2 md:order-2 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">PERAN ORANG TUA DAN KELUARGA</h2>
        <p>
Peran ayah dan keluarga sangat penting dalam mendukung ibu menyusui dan merawat bayi. Dukungan emosional dan fisik dari keluarga dapat meringankan beban ibu, mempercepat pemulihan pasca melahirkan, dan meningkatkan keberhasilan pemberian ASI eksklusif. Melalui pelukan, komunikasi, dan kehadiran yang penuh kasih sayang, keluarga dapat menciptakan lingkungan yang aman dan nyaman bagi tumbuh kembang bayi.
</p>
      </div>
    </div>
  </div>

  <!-- 6-12 Bulan -->
  <div
    v-if="selectedTopik === '6-12 Bulan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <img
        src="/mpasi.png"
        alt="Cuci Tangan"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-1 transition-transform duration-200 hover:scale-105"
      />
      <div
        class="px-4 text-center md:text-right order-2 md:order-2 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">PEMBERIAN MPASI DAN LANJUTAN ASI</h2>
        <p>
Memasuki usia 6 bulan, bayi mulai dikenalkan dengan Makanan Pendamping ASI (MPASI) karena kebutuhan gizinya sudah tidak cukup hanya dari ASI. Namun demikian, ASI tetap diberikan hingga usia 2 tahun atau lebih. MPASI harus diberikan secara tepat waktu, cukup, aman, dan dengan cara yang benar. Awali dengan tekstur lunak seperti bubur atau puree, kemudian ditingkatkan secara bertahap menjadi cincang saat bayi berusia 9–11 bulan. MPASI harus kaya protein hewani seperti daging, telur, ikan, dan hati untuk mencegah stunting dan mendukung perkembangan otak bayi
        </p>
      </div>
    </div>
  </div>

  <div
    v-if="selectedTopik === '6-12 Bulan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <div
        class="px-4 text-center md:text-left order-2 md:order-1 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">PERKEMBANGAN FISISK DAN MOTORIK</h2>
        <p>
Bayi usia 6–12 bulan mengalami perkembangan fisik dan kemampuan motorik yang pesat. Mereka mulai bisa duduk sendiri, belajar berdiri, merangkak, meraih benda, serta bermain cilukba. Di usia 9–12 bulan, bayi mulai belajar berdiri, berjalan sambil berpegangan, dan menirukan suara atau gerakan. Orang tua perlu memberi ruang aman bagi bayi untuk mengeksplorasi lingkungan dan mengembangkan kemampuan motoriknya
        </p>
      </div>
      <img
        src="/motorik.png"
        alt="ASI"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-2 transition-transform duration-200 hover:scale-105"
      />
    </div>
  </div>

  <div
    v-if="selectedTopik === '6-12 Bulan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <img
        src="/tumbuh kembang.png"
        alt="Cuci Tangan"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-1 transition-transform duration-200 hover:scale-105"
      />
      <div
        class="px-4 text-center md:text-right order-2 md:order-2 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">STIMULASI TUMBUH KEMBANG</h2>
        <p>
Stimulasi sangat penting untuk mendukung kecerdasan dan kemandirian anak. Bayi sebaiknya sering diajak berbicara, dibacakan cerita, bermain tepuk tangan, menyusun balok, atau bermain cilukba. Pada usia ini, bayi sudah bisa mulai belajar menunjuk dan menyebut nama benda, mengenal anggota keluarga, dan mulai menunjukkan rasa takut pada orang asing. Lakukan stimulasi dalam suasana yang aman dan menyenangkan
        </p>
      </div>
    </div>
  </div>

  <div
    v-if="selectedTopik === '6-12 Bulan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <div
        class="px-4 text-center md:text-left order-2 md:order-1 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">PEMERIKSAAN KESEHATAN RUTIN</h2>
        <p>
Bayi harus dibawa ke Posyandu atau fasilitas kesehatan setiap bulan untuk pemantauan pertumbuhan dan perkembangan. Pada usia 6–7 bulan, bayi perlu mendapatkan Pemeriksaan Kesehatan Anak Terintegrasi (PKAT). Bayi juga harus mendapatkan kapsul vitamin A setiap bulan Februari dan Agustus serta imunisasi dasar lengkap sesuai jadwal. Pengukuran LiLA (Lingkar Lengan Atas) juga dilakukan untuk memantau status gizi bayi
        </p>
      </div>
      <img
        src="/kesehatan bayi.png"
        alt="ASI"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-2 transition-transform duration-200 hover:scale-105"
      />
    </div>
  </div>

  <div
    v-if="selectedTopik === '6-12 Bulan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <img
        src="/gigi.png"
        alt="Cuci Tangan"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-1 transition-transform duration-200 hover:scale-105"
      />
      <div
        class="px-4 text-center md:text-right order-2 md:order-2 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">PERAWATAN GIGI DAN MULUT</h2>
        <p>
Pada usia ini, gigi bayi mulai tumbuh. Orang tua harus mulai memperhatikan kebersihan mulut bayi dengan membersihkan gigi menggunakan kain kasa atau sikat gigi anak yang sesuai. Gigi seri biasanya mulai muncul sekitar usia 9 bulan, dan anak bisa mulai diajari minum dari gelas dan makan dengan sendok sendiri
</p>
      </div>
    </div>
  </div>

  <div
    v-if="selectedTopik === '6-12 Bulan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <div
        class="px-4 text-center md:text-left order-2 md:order-1 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">MENGENAL DAN WASPADA TANDA BAHAYA</h2>
        <p>
  Orang tua perlu mengenali tanda-tanda bahaya pada bayi seperti demam tinggi, muntah, diare terus-menerus, kejang, tidak mau makan/minum, atau tampak lesu. Jika bayi mengalami tanda tersebut, segera bawa ke fasilitas kesehatan untuk mendapat penanganan lebih lanjut
        </p>
      </div>
      <img
        src="/bahaya keluarga.png"
        alt="ASI"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-2 transition-transform duration-200 hover:scale-105"
      />
    </div>
  </div>

  <!-- 12-24 Bulan -->
  <div
    v-if="selectedTopik === '12-24 Bulan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <img
        src="/fisik.png"
        alt="Cuci Tangan"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-1 transition-transform duration-200 hover:scale-105"
      />
      <div
        class="px-4 text-center md:text-right order-2 md:order-2 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">PERKEMBANGAN FISIK, MENTAL, DAN SOSIAL</h2>
        <p>
 Memasuki usia 12 hingga 24 bulan, anak mengalami perkembangan pesat dalam aspek fisik, mental, dan sosial. Anak mulai belajar berjalan, berkata-kata, serta mulai menunjukkan keinginan untuk mandiri, seperti makan dan minum sendiri. Pada usia ini, 70% kebutuhan gizinya berasal dari makanan pendamping ASI (MPASI), sementara ASI tetap diberikan karena masih memenuhi 30% kebutuhan gizi anak. Pemberian makanan harus lebih beragam dan menarik, serta menghindari makanan rendah gizi, tinggi gula dan garam, serta yang mengandung pengawet atau pemanis buatan
        </p>
      </div>
    </div>
  </div>

  <div
    v-if="selectedTopik === '12-24 Bulan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <div
        class="px-4 text-center md:text-left order-2 md:order-1 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">KESEHATAN DAN TUMBUH KEMBANAG</h2>
        <p>
    Anak perlu dibawa ke Posyandu atau fasilitas kesehatan setiap bulan untuk ditimbang, diukur, dan dipantau perkembangannya. Pemantauan ini penting untuk mencegah stunting dan memastikan tumbuh kembang anak sesuai usianya. Pemeriksaan kesehatan juga mencakup pemberian vitamin A kapsul merah dua kali setahun (Februari dan Agustus), obat cacing, serta imunisasi lanjutan untuk memperpanjang masa perlindungan terhadap berbagai penyakit
        </p>
      </div>
      <img
        src="/kesehatan bayi.png"
        alt="ASI"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-2 transition-transform duration-200 hover:scale-105"
      />
    </div>
  </div>

  <div
    v-if="selectedTopik === '12-24 Bulan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <img
        src="/gizi.png"
        alt="Cuci Tangan"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-1 transition-transform duration-200 hover:scale-105"
      />
      <div
        class="px-4 text-center md:text-right order-2 md:order-2 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">GIZI DAN MPASI</h2>
        <p>
  Kebutuhan energi dan protein anak meningkat pada usia ini. Oleh karena itu, orang tua harus memberikan MPASI yang kaya protein hewani, seperti telur, ikan, daging, dan hati. Anak sudah dapat makan makanan keluarga dengan tekstur yang sesuai. Makanan utama diberikan 3–4 kali sehari, disertai 1–2 kali camilan sehat di antara waktu makan. Hindari pemberian susu rendah lemak, makanan terlalu pedas/asam, serta makanan cepat saji yang tinggi MSG dan pengawet
       </p>
      </div>
    </div>
  </div>

  <div
    v-if="selectedTopik === '12-24 Bulan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <div
        class="px-4 text-center md:text-left order-2 md:order-1 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">STIMULASI DAN KEHADIRAN ANAK</h2>
        <p>
Stimulasi pada usia ini sangat penting untuk mendukung perkembangan kognitif dan motorik anak. Anak mulai bisa berjalan, berlari, memanjat tangga, mencoret-coret, dan menyebut bagian tubuh. Orang tua dapat melibatkan anak dalam aktivitas sederhana seperti menyapu, merapikan mainan, bernyanyi, hingga bermain peran. Anak juga bisa diajari makan dengan sendok dan garpu serta minum dari gelas sendiri. Interaksi melalui bercerita, bernyanyi, dan menjawab pertanyaan anak perlu dilakukan secara rutin dalam suasana menyenangkan
        </p>
      </div>
      <img
        src="/motorik.png"
        alt="ASI"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-2 transition-transform duration-200 hover:scale-105"
      />
    </div>
  </div>

  <div
    v-if="selectedTopik === '12-24 Bulan'"
    class="w-full flex justify-center my-10"
  >
    <div
      class="flex flex-col md:flex-row items-center gap-4 max-w-6xl mx-auto"
    >
      <img
        src="/gigi.png"
        alt="Cuci Tangan"
        class="w-full h-auto max-w-xs mx-auto md:mx-0 order-1 md:order-1 transition-transform duration-200 hover:scale-105"
      />
      <div
        class="px-4 text-center md:text-right order-2 md:order-2 text-[#37347E]"
      >
        <h2 class="text-3xl font-bold mb-4">PERAWATAN GIGI DAN MULUT</h2>
        <p>
Perawatan gigi tetap harus dilanjutkan karena pada usia 24 bulan, anak sudah memiliki sekitar 20 gigi susu. Bersihkan gigi anak dua kali sehari setelah sarapan dan sebelum tidur menggunakan sikat gigi anak berbulu halus dan pasta gigi berfluoride sebesar ½ biji kacang polong. Kebiasaan merawat gigi sejak dini sangat penting untuk mencegah gigi berlubang dan mendukung kesehatan mulut jangka panjang
       </p>
      </div>
    </div>
  </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'

const daftarTopik = [
  '0-6 Bulan',
  '6-12 Bulan',
  '12-24 Bulan',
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
