<?php
    include 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Undangan Pernikahan</title>
   <link rel="stylesheet" href="css/index.css">
</head>
<body>

    <div class="cover">
        <div class="warna"></div>
        
        <div class="garis"></div>

        <div class="isi">
    
                <p class="selamat">THE WEDDING OF</p>
                
                <h1 class="nama">Kafila & Hafan</h1>

                
                
                <div class="kotak-tanggal">
                    <span>Rabu</span>
                    <span class="tanggal"></span>
                    <span>05</span>
                    <span class="tanggal"></span>
                    <span>MEI</span>
                    <span class="tanggal"></span>
                    <span>2032</span>
                </div>

                <p class="resepsi">Kepada Yth. Bapak/Ibu/Saudara/i:</p>

                <a href="index2.php" onclick="bukaUndangan(event)" style="text-decoration: none;">
                    <button class="open-btn">
                        <span class="icon">✉</span> Buka Undangan
                    </button>
                </a>

        </div>
    </div>

    <script>
        function bukaUndangan(event) {
            // 1. Tahan perpindahan halaman sesaat agar browser sempat menyimpan data
            event.preventDefault(); 
            
            // 2. Simpan status 'ya' ke dalam localStorage browser
            localStorage.setItem("playMusic", "ya");
            
            // 3. Ambil parameter nama tamu dari URL halaman saat ini (jika ada) 
            // Agar nama tamunya tidak hilang saat pindah ke index2.php
            const urlParams = new URLSearchParams(window.location.search);
            const nama = urlParams.get('nama');
            
            // 4. Alihkan halaman ke index2.php
            if (nama) {
                window.location.href = "index2.php?nama=" + encodeURIComponent(nama);
            } else {
                window.location.href = "index2.php";
            }
        }
    </script>

    <audio id="musik">
        <source src="nikah.mp3" type="audio/mp3">
    </audio>
</body>
</html>