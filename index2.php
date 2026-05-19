<?php
    include 'koneksi.php';

    if(isset($_POST['simpan'])) {
        $nama = mysqli_real_escape_string($conn, $_POST['nama_tamu']);
        $jumlah = mysqli_real_escape_string($conn, $_POST['jumlah_tamu']);
        $kehadiran = mysqli_real_escape_string($conn, $_POST['kehadiran']);
        $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);

        $query = "INSERT INTO data_tamu (nama_tamu, jumlah_tamu, kehadiran, pesan) 
                  VALUES ('$nama', '$jumlah', '$kehadiran', '$pesan')";
        
        if(mysqli_query($conn, $query)) {
            header("location: index.php");
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Undangan Pernikahan - Kafila & Hafan</title>
    <link rel="stylesheet" href="css/index2.css">
</head>
<body> 

    <audio id="musik" loop>
        <source src="nikah.mp3" type="audio/mp3">
    </audio>

    <div class="isinya">
        <div class="section">
            <p class="arab">بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيمِ</p>
            <p>Assalamu’alaikum Warahmatullahi Wabarakatuh</p>
            <p>Maha Suci Allah yang telah menciptakan mahluk-Nya berpasang-pasangan. Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud mengundang Bapak/Ibu/Saudara/i dalam acara resepsi pernikahan kami:</p>
        </div>

        <h1>Kafila & Hafan</h1>

        <div class="section">
            <span class="name">Kafila aruni maheswari</span>
            <p>Putri tercinta dari Bapak Mansyur Al Fatih & Ibu Khadijah Azzahra</p>
            
            <p class="and">dengan</p>
            
            <span class="name">Hafan arshaka</span>
            <p>Putra tercinta dari Bapak Abdurrohman Wahid & Ibu Azizah Hanum</p>
        </div>

        <div class="section">
    <h3>GALERI MOMEN</h3>
    <div class="gallery">
        <img src="img/nikah.png" alt="Momen 1">
        <img src="img/yoo.png" alt="Momen 2">
        <img src="img/yah.png" alt="Momen 3">
        <img src="img/yii.png" alt="Momen 4">
    </div>
</div>

        <div class="kata">
            "Dan di antara tanda-tanda kekuasaan-Nya ialah Dia menciptakan untukmu isteri-isteri dari jenismu sendiri, supaya kamu cenderung dan merasa tenteram kepadanya, dan dijadikan-Nya diantaramu rasa kasih dan sayang." <br> <strong>(QS. Ar-Rum: 21)</strong>
        </div>

        <hr>

        <div class="akad">
            <h3>ACARA AKAD & RESEPSI</h3>
            <div class="date">RABU, 05 MEI 2032</div>
            <p>
                <strong>Pukul:</strong> 09.00 WIB - Selesai<br>
                <strong>Bertempat di:</strong><br>
                Kediaman Mempelai Wanita<br>
                Jl. Contoh Alamat No. 123, Kota Anda
            </p>
            <a href="https://www.google.com/maps/place/The+Westin+Jakarta/@-6.2237501,102.2196029,7z/data=!4m10!1m2!2m1!1sthe+westin!3m6!1s0x2e69f3f1144aa5e5:0x55b5886634b5a317!8m2!3d-6.2237501!4d106.8338607!15sCgp0aGUgd2VzdGluIgOIAQFaDCIKdGhlIHdlc3RpbpIBBWhvdGVs4AEA!16s%2Fg%2F11ckvvj713?entry=ttu&g_ep=EgoyMDI2MDUxMy4wIKXMDSoASAFQAw%3D%3D" target="_blank" class="btn-lokasi">📍 Lihat Lokasi </a>
        </div>

        <hr>

        <div class="tamu">
            <h2>Buku Tamu & Ucapan</h2>
            <form method="post">
                <div class="tamu">
                    <label>Nama Tamu</label>
                    <input type="text" name="nama_tamu" placeholder="Masukkan nama Anda" required>
                </div>
                <div class="tamu">
                    <label>Jumlah Tamu</label>
                    <input type="number" name="jumlah_tamu" placeholder="1" required>
                </div>
                <div class="tamu">
                    <label>Kehadiran</label>
                    <select name="kehadiran" required>
                        <option value="">Pilih Kehadiran</option>
                        <option value="Hadir">Hadir</option>
                        <option value="Insyaallah Hadir">Insyaallah Hadir</option>
                        <option value="Tidak Hadir">Tidak Hadir</option>
                    </select>
                </div>
                <div class="tamu">
                    <label>Ucapan & Do'a</label>
                    <textarea name="pesan" placeholder="Berikan ucapan terbaik Anda" required></textarea>
                </div>
                <button type="submit" name="simpan" class="btn-kirim">Kirim Ucapan</button>
            </form>
        </div>

        <div class="akad">
            <p>Ungkapan terima kasih yang tulus dari kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu bagi kami berdua.</p>
            <p>Wassalamu’alaikum Warahmatullahi Wabarakatuh</p>
            <p>Kami yang berbahagia,</p>
            <h2 class="pasangan">Kafila & Hafan</h2>
        </div>

    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const audio = document.getElementById("musik");

            // Memeriksa apakah ada sinyal 'ya' dari halaman cover sebelumnya
            if (localStorage.getItem("playMusic") === "ya") {
                audio.play().then(() => {
                    console.log("Musik diputar otomatis dengan sukses!");
                }).catch((error) => {
                    console.log("Autoplay diblokir browser, musik akan menyala pada ketukan layar pertama:", error);
                    
                    // Antisipasi jika browser mobile menerapkan proteksi super ketat
                    document.addEventListener('click', () => {
                        audio.play();
                    }, { once: true });
                });
            }
        });
    </script>
</body>
</html>