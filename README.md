# LatihanMK03

## Bahagian 3

### Soalan 1

Kod yang menggunakan input pengguna tanpa semakan dan pengendalian yang sesuai adalah berbahaya kerana penyerang boleh menghantar nilai yang tidak dijangka untuk mengubah tingkah laku aplikasi atau mendedahkan data. Jika input dipaparkan terus pada halaman, ia juga boleh menjalankan skrip berbahaya dalam pelayar pengguna. Oleh itu, sahkan input, gunakan pertanyaan berparameter untuk pangkalan data, dan escape output mengikut konteks.

### Soalan 2

Kata laluan perlu disimpan menggunakan cincangan sehala kerana nilai asal tidak boleh diperoleh semula daripada cincangan. Semasa log masuk, aplikasi mengesahkan kata laluan yang dimasukkan dengan `password_verify()` tanpa menyimpan kata laluan dalam bentuk teks biasa. Gunakan `password_hash()` untuk menghasilkan cincangan yang kuat dan unik bagi setiap kata laluan; ini mengurangkan risiko jika pangkalan data atau fail pengguna terdedah.