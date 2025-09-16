<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">Login</div>
                <div class="card-body">
                    
                    <form id="loginForm">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email address</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Login</button>
                    </form>
                    <div id="error-message" class="mt-3 text-danger"></div>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // 1. Ambil elemen form HTML berdasarkan ID-nya
    const loginForm = document.getElementById('loginForm');
    const errorMessage = document.getElementById('error-message');

    // 2. Tambahkan "pendengar" yang akan aktif saat tombol "submit" ditekan
    loginForm.addEventListener('submit', async function (event) {
        // 3. Cegah form melakukan refresh halaman (perilaku default)
        event.preventDefault();

        // 4. Kumpulkan data dari input `email` dan `password`
        const formData = new FormData(loginForm);

        try {
            // 5. Kirim data ke backend API menggunakan `fetch`
            const response = await fetch('http://127.0.0.1:8000/api/login', {
                method: 'POST', // Menggunakan metode POST
                body: formData, // Isi data-nya dari form
                headers: {
                    'Accept': 'application/json' // Memberitahu Laravel kita mau jawaban JSON
                }
            });

            // 6. Ubah jawaban dari server (yang berupa teks JSON) menjadi objek
            const data = await response.json();

            // 7. Cek apakah response dari server sukses (kode status 2xx)
            if (response.ok) {
                // Jika SUKSES:
                console.log('Login berhasil:', data);
                
                // 8. SIMPAN TOKEN! Ini bagian krusial. Kita simpan token di
                //    localStorage browser agar bisa digunakan di halaman lain.
                localStorage.setItem('api_token', data.access_token);
                
                // 9. Arahkan pengguna ke halaman dashboard (akan kita buat nanti)
                alert('Login berhasil! Anda akan diarahkan ke dashboard.');
                window.location.href = '/dashboard'; // Baris ini bisa diaktifkan nanti
            } else {
                // Jika GAGAL:
                // 10. Tampilkan pesan error yang dikirim oleh API
                console.error('Login gagal:', data);
                errorMessage.textContent = data.message || 'Terjadi kesalahan.';
            }

        } catch (error) {
            // Jika terjadi error jaringan
            console.error('Error jaringan:', error);
            errorMessage.textContent = 'Tidak bisa terhubung ke server.';
        }
    });
</script>
</body>
</html>