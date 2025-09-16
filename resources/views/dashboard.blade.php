<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h1>Selamat datang, <span id="user-name" class="text-primary">...memuat...</span></h1>
    <p>Anda berhasil login dan mengakses halaman yang aman.</p>
    <button id="logoutButton" class="btn btn-danger">Logout</button>
</div>


<script>
    // Jalankan kode ini setelah seluruh halaman HTML selesai dimuat
    document.addEventListener('DOMContentLoaded', async function() {

        // 1. Ambil token dari localStorage browser
        const token = localStorage.getItem('api_token');
        const userNameSpan = document.getElementById('user-name');

        // 2. PENJAGA KEAMANAN SISI FRONTEND:
        //    Jika tidak ada token, jangan lanjutkan, langsung tendang ke halaman login.
        if (!token) {
            alert('Anda harus login terlebih dahulu!');
            window.location.href = '/login';
            return;
        }

        try {
            // 3. Panggil endpoint API `/api/user` yang aman
            const response = await fetch('http://127.0.0.1:8000/api/user', {
                method: 'GET',
                // 4. INI BAGIAN TERPENTING:
                //    Kita menyertakan token di dalam "Authorization Header".
                //    Ini adalah cara kita "menunjukkan kartu anggota" ke satpam Sanctum.
                headers: {
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + token 
                }
            });

            // 5. Jika request berhasil (token valid)
            if (response.ok) {
                const user = await response.json();
                // 6. Tampilkan nama user di halaman
                userNameSpan.textContent = user.name;
            } else {
                // 7. Jika request gagal (misal: token sudah tidak valid)
                console.error('Gagal mengambil data user:', await response.json());
                alert('Sesi Anda telah berakhir, silakan login kembali.');
                localStorage.removeItem('api_token'); // Hapus token yang salah
                window.location.href = '/login'; // Tendang ke halaman login
            }
        } catch (error) {
            console.error('Terjadi error:', error);
            userNameSpan.textContent = 'Gagal memuat data';
        }

        // Logika untuk tombol logout
        document.getElementById('logoutButton').addEventListener('click', function() {
            localStorage.removeItem('api_token');
            alert('Anda berhasil logout.');
            window.location.href = '/login';
        });
    });
</script>
</body>
</html>