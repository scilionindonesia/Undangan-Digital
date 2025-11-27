<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@400;700;900&display=swap" rel="stylesheet">
    <title>Judul Halaman</title>

<style>
    body {
            height: 100vh; 
            background-image: url(https://i.pinimg.com/1200x/00/97/7e/00977ee66bd6b89aa1094af46105f172.jpg); 
            background-attachment: fixed; 
            background-size: cover; 
            background-position: center; 
          }

   
</style>
<link rel="stylesheet" href="style.css">
-- ?v=<?php echo time(); ?> --

</head>

<body>
  <div id="containernavigasi">
      <nav id="alternatif" class="navigasi">
          <a href="#target" class="no-refresh">
              <img class="icongambar" src="navigasi/icon (1).jpg">
          </a>
          <a href="#h3" class="no-refresh">
              <img class="icongambar" src="navigasi/icon (2).jpg">
          </a>
          <a href="#h4" class="no-refresh">
              <img class="icongambar" src="navigasi/icon (6).jpg">
          </a>
          <a href="#h5" class="no-refresh">
              <img class="icongambar" src="navigasi/icon (4).jpg">
          </a>
          <a href="#h6" class="no-refresh">
              <img class="icongambar" src="navigasi/icon (5).jpg">
          </a>
          <a href="#h8" class="no-refresh">
              <img class="icongambar" src="navigasi/icon (3).jpg">
          </a>
      </nav>

      <script>
      document.querySelectorAll(".no-refresh").forEach(link => {
          link.addEventListener("click", function(e){
              e.preventDefault(); // mencegah refresh
              const id = this.getAttribute("href");
              document.querySelector(id).scrollIntoView({ behavior: "smooth" });
          });
      });
      </script>


      <button id="playPauseBtn">Play</button>
      <div id="player"></div>

      <!-- Load YouTube Iframe API -->
      <script src="https://www.youtube.com/iframe_api"></script>
      <script>
          let player;
          let isPlaying = false;

          // Load player
          function onYouTubeIframeAPIReady() {
              player = new YT.Player('player', {
                  height: '0',
                  width: '0',
                  videoId: 'MHCsrKA9gh8', // Ganti dengan ID video YouTube Music
                  playerVars: {
                      autoplay: 0,
                      controls: 0,
                      modestbranding: 1
                  },
                  events: {
                      'onReady': onPlayerReady
                  }
              });
          }

          function onPlayerReady() {
              const btn = document.getElementById("playPauseBtn");

              btn.onclick = function () {
                  if (!isPlaying) {
                      player.playVideo();
                      btn.innerText = "Pause";
                      isPlaying = true;
                  } else {
                      player.pauseVideo();
                      btn.innerText = "Play";
                      isPlaying = false;
                  }
              };
          }
      </script>
  </div>
  

  <div class="overlay" id="lockScreen">
      <div id="contdaun">
          <div id="daun"></div>
      </div>
      <div id="contdaun2">
          <div id="daun2"></div>
      </div>
      <div id="contover" class="container">
          <div class="weare">We Are Getting Married</div>
          <div class="gambar">
              <img src="https://i.pinimg.com/1200x/cb/38/77/cb387711cc7c289f21886f47ff7ab263.jpg">
          </div>
          <div class="namapasangan">
              <h2>Pria & Wanita</h2>
              <p>Kepada Yth. Bapak/Ibu/Saudara/i</p>
          </div>
          <div class="bukaundangan">
              <button class="open-btn" id="openBtn">
              <a href="#target" class="box">Buka Undangan</a>
              </button>
          </div>
      </div>
  </div>

  <div id="leftBox"></div>
  <div id="rightBox"></div>

  <script>
    const openBtn = document.getElementById('openBtn');
    const lockScreen = document.getElementById('lockScreen');
    const btn = document.getElementById("playPauseBtn");


    openBtn.addEventListener('click', () => {
      // Tambahkan kelas hidden (geser ke atas)
      lockScreen.classList.add('overlay-hidden');
      player.playVideo();
      btn.innerText = "Pause";
      isPlaying = true;

      // Setelah animasi selesai (0.8 detik), aktifkan scroll
      setTimeout(() => {
        document.body.style.overflow = 'auto';
      }, 800);
    });
  </script>

  <script>
  const leftBox = document.getElementById("leftBox");
  const rightBox = document.getElementById("rightBox");
  const bton = document.getElementById('openBtn');

  bton.addEventListener("click", () => {

    // tampilkan DOM
    leftBox.classList.remove("hidden");
    rightBox.classList.remove("hidden");

    // reset animasi kiri
    leftBox.classList.remove("animate-left");
    void leftBox.offsetWidth;

    // reset animasi kanan
    rightBox.classList.remove("animate-right");
    void rightBox.offsetWidth;

    // jalankan animasi
    leftBox.classList.add("animate-left");
    rightBox.classList.add("animate-right");
  });
  </script>
  
  <div id="target" class="halamandua">
    <img id="hanging" src="resources/bottom.png">
      <div class="container">
          <div class="pembuka">
              <p>Assalamu'alaikum</p>
              <p>Dengan Memanjatkan Puji dan Syukur ke Hadirat Allah SWT, Serta Dengan Memohon Ridho-nya Kami Bermaksud Mengadakan Acara Pernikahan Kami :</p>
          </div>
          <div class="fotosepasang">
              <div class="fotowajah">
                  <img src="https://i.pinimg.com/1200x/cb/38/77/cb387711cc7c289f21886f47ff7ab263.jpg">
                  <h3 class="namawanita">Isna</h3>
              </div>
              <div>
                  <img class="cincin" src="https://blogger.googleusercontent.com/img/b/R29vZ2xl/AVvXsEiZofCg_SSKCrVKcQBLx9O8W7b7s8q-SPrRbM2_9rO-lfHZtBmn5f_mFSu8LVguVyVyshRKU9GDLRT3DFWoTWW_RY_53xbNQOuEoRZpgWriOVZUKLFejtqTsDa6ID5Qe0CIIUJXAaFvopqdREb8hD3nVkUV0c8qV4pO-uY50FlD0Z7qoxUxfXqp8VhR78I/s320/Cincin%20Kawin.png" alt="Cincin Kawin">
              </div>
              <div class="fotowajah">
                  <img src="https://i.pinimg.com/1200x/cb/38/77/cb387711cc7c289f21886f47ff7ab263.jpg">
                  <h3 class="namapria">Rendy</h3>
              </div>
          </div>
          <div class="detailmempelai">
              <div>
                  <h2>Isna Fitrotul Aini</h2>
                  <p>Putri dari Bapak Moh Abidin &</p>
                  <p>Ibu Khoridah (Almh)</p>
              </div>
              <h2>&</h2>
              <div>
                  <h2>Rendy Ramanda</h2>
                  <p>Putra dari Bapak Romadhon al Rofiq &</p>
                  <p>Ibu Titin Sumarni</p>
              </div>
         </div>
      </div>
    <img id="putdown" src="resources/bottom.png">
  </div>

  <div id="h3" class="halamantiga">
      <div class="header">
          <h2>Save The Date</h2>
      </div>
      <div class="pembatasheader"></div>
      <div class="container">
          <p id="rang">Rangkaian Acara Yang Akan Diselenggarakan</p>
          <div class="minicontainer">
              <div class="akadnikah">
                  <h3>Akad Nikah</h3>
                  <div class="tanggal">
                      <h4>Selasa</h4>
                      <h4>26 / 2026</h4>
                      <h4>Aug</h4>
                  </div>
                  <div class="waktu">
                      <p id="jam">Pukul 08:00 WIB - Selesai</p>
                     <p>Alamat</p>
                     <p>(Kediaman Mempelai Wanita)</p>
                     <p>Jotang, Kabupaten Kendal, Jawa Tengah</p>
                  </div>
                  <a href="https://maps.app.goo.gl/328WEZ9EuponCdPt8" target="_blank">
                      <div class="lihatlokasi">Lihat Lokasi</div>
                  </a>
              </div>
              <div class="akadnikah">
                  <h3>Resepsi</h3>
                  <div class="tanggal">
                      <h4>Selasa</h4>
                      <h4>26 / 2026</h4>
                      <h4>Aug</h4>
                  </div>
                  <div class="waktu">
                      <p id="jam">Pukul 10:00 WIB - Selesai</p>
                      <p>Alamat</p>
                      <p>(Kediaman Mempelai Wanita)</p>
                      <p>Jotang, Kabupaten Kendal, Jawa Tengah</p>
                  </div>
                  <a href="https://maps.app.goo.gl/328WEZ9EuponCdPt8" target="_blank">
                      <div class="lihatlokasi">Lihat Lokasi</div>
                  </a>
              </div>
          </div>
      </div>
  </div>

  <div id="h4" class="halamanempat">
    <img id="hanging" src="resources/bottom.png">
      <div class="header">
          <h2>Momen Indah Kami</h2>
      </div>
      <div class="container">
          <p>The Memorable Wedding Gallery</p>
          <div class="fotokenangan">

              <div class="galeri">
                  <button class="arrow-btn" onclick="gantiGambar(-1)">&#10094;</button> <!-- Panah kiri -->
                  
                  <img id="gambar" class="slider" src="Image/1.jpg" alt="Gambar">
               
                  <button class="arrow-btn" onclick="gantiGambar(1)">&#10095;</button> <!-- Panah kanan -->
              </div>

              <script>
              // Daftar gambar
              const gambarList = [
                  "Image/1.jpg",
                  "Image/2.jpg",
                  "Image/3.jpg",
                  "Image/4.jpg"
              ];

              let index = 0;

              function gantiGambar(arah) {
                  index += arah;
                  if (index < 0) index = gambarList.length - 1;
                  if (index >= gambarList.length) index = 0;
                  document.getElementById("gambar").src = gambarList[index];
              }

              // Ganti otomatis setiap 5 detik
              setInterval(() => gantiGambar(1), 6000);
              </script>
          </div>
          <p>Do'a Restu Anda merupakan Karunia yang sangat berarti bagi kami</p>
      </div>
    <img id="putdown" src="resources/bottom.png">
  </div>

  <div id="h5" class="halamanenam">
    <img id="hanging" src="resources/bottom.png">
      <div class="header">
          <h2>Kisah Kami</h2>
      </div>
      <div id="garis">
          <img src="resources/garis.png">
      </div>
      <div class="container">
          <div class="paragraf">
              <h4>Awal Bertemu</h4>
              <p>Awal berkenalan tahun 2021, kisah ini berawal ketika kita bertemu di KKN</p>
          </div>
              <div class="paragraf">
              <h4>Lamaran</h4>
          <p>Lamaran Desember 2025, datang untuk melamar dan memutuskan untuk menikah pada 26 Agustus 2026.</p>
          </div>
          <div class="paragraf">
              <h4>Menikah</h4>
              <p>Menikah Agustus 2026, jika dihitung dengan jari, sampai pada hari berbahagia ini begitu singkat. Namun untuk suatu do'a akan terus menerus mengalir. Untuk itu kami memohon do'a dari keluarga, saudara dan sahabat. Agar acara kami berjalan dengan baik. Lancar dan dipermudahkan dalam segala hal</p>
          </div>
      </div>
    <img id="putdown" src="resources/bottom.png">
  </div>


<div id="h6" class="halamanlima">
  <img id="hanging" src="resources/bottom.png">
      <div class="header">
          <h2>Beri Hadiah</h2>
      </div>
      <div class="container">
          <p>Jika memberi adalah tanda kasih anda, anda dapat memberikan hadiah secara cashles ke rekening mempelai atau kado ke alamat mempelai</p>

          <div id="copyDiv" class="copy-div" tabindex="0" role="button" aria-label="Teks yang bisa disalin">
              <div class="toast" id="toast">Tersalin!</div>
              <img src="https://image.cermati.com/v1428073854/brands/avqoa9rfng8bklutfhm6.jpg">
              <div class="text">A.N. RENDY RAMANDA</div>
              <div class="text" id="textToCopy">2460900991</div>
          </div>

          <script>
          (function () {
            const copyDiv = document.getElementById('copyDiv');
            const textEl = document.getElementById('textToCopy');
            const toast = document.getElementById('toast');

          // Tampilkan toast singkat
          function showToast(msg = 'Tersalin!', ms = 3000) {
            toast.textContent = msg;
            toast.classList.add('show');
            clearTimeout(showToast._t);
            showToast._t = setTimeout(() => toast.classList.remove('show'), ms);
          }

          // Fungsi salin teks dengan fallback
          async function copyText(text) {
            if (!text) return false;
            // Cek Clipboard API modern (HTTPS / secure context)
            if (navigator.clipboard && navigator.clipboard.writeText) {
              try {
                await navigator.clipboard.writeText(text);
                return true;
              } catch (err) {
                // kalau error, jatuhkan ke fallback
                console.warn('Clipboard API gagal, gunakan fallback', err);
              }
            }

            // Fallback: gunakan textarea sementara + execCommand
            try {
              const ta = document.createElement('textarea');
              ta.value = text;
              // hindari tampil di layar
              ta.style.position = 'fixed';
              ta.style.left = '-9999px';
              ta.style.top = '0';
              document.body.appendChild(ta);
              ta.focus();
              ta.select();

              const ok = document.execCommand('copy');
              document.body.removeChild(ta);
              return ok;
            } catch (err) {
              console.error('fallback copy gagal', err);
              return false;
            }
        }

            // Handler klik div
            async function handleClickCopy(e) {
              // ambil teks yang ingin disalin
              const text = textEl.innerText.trim();
              const ok = await copyText(text);
              if (ok) {
                showToast('Tersalin!');
              } else {
              // ketika gagal, tampil pesan alternatif dan sediakan seleksi agar user bisa Ctrl+C
                showToast('Gagal menyalin — pilih & tekan Ctrl/Cmd+C', 2200);
              // buat seleksi range ke elemen teks
              try {
                const range = document.createRange();
                range.selectNodeContents(textEl);
                const sel = window.getSelection();
                sel.removeAllRanges();
                sel.addRange(range);
              } catch (err) {
                // ignore
              }
            }
          }

            // Event listener untuk klik dan keyboard (Enter / Space) agar dapat dioperasikan dengan keyboard
            copyDiv.addEventListener('click', handleClickCopy);
            copyDiv.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ' || e.key === 'Spacebar') {
              e.preventDefault();
              handleClickCopy(e);
            }
          });

          // Tambahan: saat fokus, beri outline untuk aksesibilitas
          copyDiv.addEventListener('focus', () => copyDiv.style.boxShadow = '0 8px 30px rgba(3,8,20,0.6)');
          copyDiv.addEventListener('blur', () => copyDiv.style.boxShadow = '');
        })();
      </script>

          <div id="copyDiv2" class="copy-div2" tabindex="0" role="button" aria-label="Teks yang bisa disalin">
              <div class="toast2" id="toast2">Tersalin!</div>
              <img src="https://image.cermati.com/v1428073854/brands/avqoa9rfng8bklutfhm6.jpg">
              <div class="text">A.N. ISNA FITROTUL AINI</div>
              <div class="text" id="textToCopy2">8034061910</div>
          </div>

          <script>
          (function () {
            const copyDiv = document.getElementById('copyDiv2');
            const textEl = document.getElementById('textToCopy2');
            const toast = document.getElementById('toast2');

          // Tampilkan toast singkat
          function showToast(msg = 'Tersalin!', ms = 3000) {
            toast.textContent = msg;
            toast.classList.add('show');
            clearTimeout(showToast._t);
            showToast._t = setTimeout(() => toast.classList.remove('show'), ms);
          }

          // Fungsi salin teks dengan fallback
          async function copyText(text) {
            if (!text) return false;
            // Cek Clipboard API modern (HTTPS / secure context)
            if (navigator.clipboard && navigator.clipboard.writeText) {
              try {
                await navigator.clipboard.writeText(text);
                return true;
              } catch (err) {
                // kalau error, jatuhkan ke fallback
                console.warn('Clipboard API gagal, gunakan fallback', err);
              }
            }

            // Fallback: gunakan textarea sementara + execCommand
            try {
              const ta = document.createElement('textarea');
              ta.value = text;
              // hindari tampil di layar
              ta.style.position = 'fixed';
              ta.style.left = '-9999px';
              ta.style.top = '0';
              document.body.appendChild(ta);
              ta.focus();
              ta.select();

              const ok = document.execCommand('copy');
              document.body.removeChild(ta);
              return ok;
            } catch (err) {
              console.error('fallback copy gagal', err);
              return false;
            }
        }

            // Handler klik div
            async function handleClickCopy(e) {
              // ambil teks yang ingin disalin
              const text = textEl.innerText.trim();
              const ok = await copyText(text);
              if (ok) {
                showToast('Tersalin!');
              } else {
              // ketika gagal, tampil pesan alternatif dan sediakan seleksi agar user bisa Ctrl+C
                showToast('Gagal menyalin — pilih & tekan Ctrl/Cmd+C', 2200);
              // buat seleksi range ke elemen teks
              try {
                const range = document.createRange();
                range.selectNodeContents(textEl);
                const sel = window.getSelection();
                sel.removeAllRanges();
                sel.addRange(range);
              } catch (err) {
                // ignore
              }
            }
          }

            // Event listener untuk klik dan keyboard (Enter / Space) agar dapat dioperasikan dengan keyboard
            copyDiv.addEventListener('click', handleClickCopy);
            copyDiv.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ' || e.key === 'Spacebar') {
              e.preventDefault();
              handleClickCopy(e);
            }
          });

          // Tambahan: saat fokus, beri outline untuk aksesibilitas
          copyDiv.addEventListener('focus', () => copyDiv.style.boxShadow = '0 8px 30px rgba(3,8,20,0.6)');
          copyDiv.addEventListener('blur', () => copyDiv.style.boxShadow = '');
        })();
      </script>        
      </div>
    <img id="putdown" src="resources/bottom.png">
  </div>

  <div id="h7" class="halamantujuh">
    <img id="hanging" src="resources/bottom.png">
      <div class="header">
          <h2>Wishes</h2>
      </div>
      <div class="container">
          <h4>Kirimkan Ucapan Dan Do'a Restu Untuk Kami</h4>
          <p> Ucapan Selamat Dan Kebahagiaan Bisa Dari Mana Saja. Tanpa Jabat-Jabatan Tangan Atau Pelukan-Pelukan Hangat, Masih Ada Simpul-Simpul Seyum Dan Doa-Doa Baik Yang Kami Hrapkan.</p>
          <div id="komen">
              <p>Segala komentar dan tulisan yang anda berikan adalah cerminan dari diri pribadi Anda! Terima Kasih..</p>
          </div>
      </div>
    <img id="putdown" src="resources/bottom.png">
  </div>


  <div id="h8" class="comment-box">
    <img id="hanging" src="resources/bottom.png">
    <div class="header">
        <h2>Konfirmasi Kehadiran</h2>
    </div>
    <div>
        <div class="formkomentar">
        <form id="formKomentar">
           <input type="text" name="nama" placeholder="Nama Anda" required>
            <select name="pilihan" required>
                <option value="">Pilih Kehadiran</option>
                <option value="Hadir">Hadir</option>
                <option value="Tidak Hadir">Tidak Hadir</option>
            </select>
            <textarea name="komentar" placeholder="Tulis pesan atau ucapan Anda..." required></textarea>
           <button type="submit">Kirim Ucapan</button>
       </form>
       </div>

       <div id="daftarKomentar">
        <?php
        // Pastikan file komentar.txt bisa dibaca
      $data = [];
        if (file_exists("komentar.txt")) {
           $fileContent = @file("komentar.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (is_array($fileContent)) {
           $data = $fileContent;
           }
        }

        if (empty($data)) {
            echo "<p>Belum ada komentar</p>";
        } else {
            foreach (array_reverse($data) as $baris) {
                if (trim($baris) == '') continue;

                $pecah = explode("|", $baris);
                $nama    = $pecah[0] ?? 'Anonim';
                $pilihan = $pecah[1] ?? '';
                $komen   = $pecah[2] ?? '';
                $waktu   = $pecah[3] ?? '';

                $classPilihan = ($pilihan == "Hadir") ? "hadir" : "tidak-hadir";

                echo "
                <div class='komentar'>
                    <div class='info'>
                        <strong>" . htmlspecialchars($nama) . "</strong>
                        <span class='$classPilihan'>" . htmlspecialchars($pilihan) . "</span>
                    </div>
                    <p>" . nl2br(htmlspecialchars($komen)) . "</p>
                    <span class='waktu'>" . htmlspecialchars($waktu) . "</span>
                </div>
                ";
            }
        }
        ?>
    </div>

<!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(function() {
        $("#formKomentar").on("submit", function(e) {
            e.preventDefault();

            $.ajax({
                url: "simpan.php",
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    $("#daftarKomentar").prepend(res);
                    $("#formKomentar")[0].reset();
                },
                error: function() {
                    alert("Terjadi kesalahan saat mengirim komentar.");
                }
            });
        });
    });
    </script>
    </div>
    
    <div class="container">
         <h4>Dan di antara tanda tanda (kebesaran) Nya ialah Dia menciptakan pasangan pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang Sungguh. pada yang demikian itu benar benar terdapat tanda tanda (kebesaran Allah) bagi kamu yang berpikir.</h4>
          <h4>Ar Rum : 21</h4>
    </div>
    <img id="putdown" src="resources/bottom.png">
  </div>

  <div id="h9" class="halamansembilan">
    <img id="hanging" src="resources/bottom.png">
      <div class="container">
          <div class="kamiyang">Kami yang berbahagia,</div>
          <div class="gambar">
              <img src="https://i.pinimg.com/1200x/cb/38/77/cb387711cc7c289f21886f47ff7ab263.jpg" width="250" height="250">
          </div>
          <div class="namapasangan">
              <h2>Rendy & Isna</h2>
          </div>
          <div class="keluargamempelai">
              <div class="rinci">
                  <p>Keluarga Besar</p>
                  <h3>Mempelai Wanita</h3>
                  <p>Bapak Abidin dan  Ibu Khoridah (Almh)</p>
              </div>
              <div class="rinci">
                  <p>Keluarga Besar</p>
                  <h3>Mempelai Pria</h3>
                  <p>Bapak Romadhon dan  Ibu Sumarni</p>
              </div>
          </div>
      </div>
    <img id="putdown" src="resources/bottom.png">
  </div>

  <div class="footer">
      <h4>scilion.co.id</h4>
      <div class="icon">
          <a href="https://www.instagram.com/scilion.id?igsh=a3IyYTZxajQybGxs">
              <img src="resources\insta.png" width="20" height="20">
          </a>
          <a href="https://wa.link/eifg8u">
              <img src="resources\wa.png" width="20" height="20">
          </a>
          <a href="https://www.tiktok.com/@scilion.id?_r=1&_t=ZS-91kXd8dGCe5">
              <img src="resources\tiktok.png" width="20" height="20">
          </a>
      </div>
      <p>Hubungi Kami</p>
  </div>

  <script>
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('show');     // muncul
      } else {
        entry.target.classList.remove('show');  // kembali ke posisi semula
      }
    });
  });

  document.querySelectorAll('.container').forEach(el => observer.observe(el));
  </script>

</body>
</html>
