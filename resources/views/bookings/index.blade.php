<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Daftar Booking Saya</h1>
        <a href="{{ route('bookings.create') }}" class="btn btn-primary">Buat Booking Baru</a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Ruangan</th>
                        <th>Waktu Mulai</th>
                        <th>Waktu Selesai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="bookings-table-body">
                    <tr>
                        <td colspan="5" class="text-center">Memuat data...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    const token = localStorage.getItem('api_token');
    const tableBody = document.getElementById('bookings-table-body');

    // PENJAGA KEAMANAN FRONTEND
    if (!token) {
        alert('Anda harus login terlebih dahulu!');
        window.location.href = '/login';
    }

    // 1. FUNGSI UNTUK MENGAMBIL DAN MENAMPILKAN BOOKING
    async function fetchMyBookings() {
        try {
            // Panggil endpoint GET /api/bookings untuk mendapatkan data booking milik user
            const response = await fetch('http://127.0.0.1:8000/api/bookings', {
                headers: {
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + token
                }
            });

            if (!response.ok) throw new Error('Gagal memuat data booking.');

            const bookings = await response.json();
            tableBody.innerHTML = ''; // Kosongkan tabel

            if (bookings.length === 0) {
                tableBody.innerHTML = '<tr><td colspan="5" class="text-center">Anda belum memiliki booking.</td></tr>';
                return;
            }

            // Loop melalui setiap data booking dan buat baris tabel baru
            bookings.forEach(booking => {
                const row = `
                    <tr>
                        <td>${booking.room.name}</td>
                        <td>${new Date(booking.start_time).toLocaleString()}</td>
                        <td>${new Date(booking.end_time).toLocaleString()}</td>
                        <td><span class="badge bg-success">${booking.status}</span></td>
                        <td>
                            <button class="btn btn-danger btn-sm" onclick="cancelBooking(${booking.id})">
                                Batalkan
                            </button>
                        </td>
                    </tr>
                `;
                tableBody.innerHTML += row;
            });
        } catch (error) {
            console.error(error);
            tableBody.innerHTML = '<tr><td colspan="5" class="text-center">Gagal memuat data.</td></tr>';
        }
    }

    // 2. FUNGSI UNTUK MEMBATALKAN BOOKING
    async function cancelBooking(bookingId) {
        // Minta konfirmasi dari user sebelum menghapus
        if (!confirm('Apakah Anda yakin ingin membatalkan booking ini?')) {
            return;
        }

        try {
            // Panggil endpoint DELETE /api/bookings/{id} untuk menghapus data
            const response = await fetch(`http://127.0.0.1:8000/api/bookings/${bookingId}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + token
                }
            });

            // Jika gagal (misal: error 403 Forbidden karena bukan pemiliknya)
            if (!response.ok) {
                const errorData = await response.json();
                throw new Error(errorData.message || 'Gagal membatalkan booking.');
            }

            // Jika sukses (status 204 No Content)
            alert('Booking berhasil dibatalkan!');
            fetchMyBookings(); // Muat ulang daftar booking untuk menampilkan perubahan
        } catch (error) {
            console.error(error);
            alert(error.message);
        }
    }

    // Jalankan fungsi untuk mengambil data saat halaman pertama kali dibuka
    fetchMyBookings();
</script>
</body>
</html>