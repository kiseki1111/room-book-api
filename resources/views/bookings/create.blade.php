<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Booking Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Formulir Booking Ruangan</div>
                <div class="card-body">

                    <form id="bookingForm">
                        <div class="mb-3">
                            <label for="room_id" class="form-label">Pilih Ruangan</label>
                            <select class="form-select" id="room_id" name="room_id" required>
                                <option selected disabled value="">... Memuat ruangan ...</option>
                                </select>
                        </div>
                        <div class="mb-3">
                            <label for="start_time" class="form-label">Waktu Mulai</label>
                            <input type="datetime-local" class="form-control" id="start_time" name="start_time" required>
                        </div>
                        <div class="mb-3">
                            <label for="end_time" class="form-label">Waktu Selesai</label>
                            <input type="datetime-local" class="form-control" id="end_time" name="end_time" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Buat Booking</button>
                    </form>
                    <div id="message" class="mt-3"></div>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Ambil elemen-elemen yang kita butuhkan dari HTML
    const roomSelect = document.getElementById('room_id');
    const bookingForm = document.getElementById('bookingForm');
    const messageDiv = document.getElementById('message');

    // 1. Ambil token dari localStorage, ini adalah "kunci" kita
    const token = localStorage.getItem('api_token');

    // PENJAGA KEAMANAN FRONTEND: Jika tidak ada token, tendang ke halaman login
    if (!token) {
        alert('Anda harus login terlebih dahulu!');
        window.location.href = '/login';
    }

    // 2. FUNGSI UNTUK MENGAMBIL DAFTAR RUANGAN DARI API
    async function populateRooms() {
        try {
            // Panggil endpoint GET /api/rooms dengan membawa token
            const response = await fetch('http://127.0.0.1:8000/api/rooms', {
                headers: {
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + token
                }
            });

            if (!response.ok) throw new Error('Gagal memuat data ruangan.');

            const rooms = await response.json();
            roomSelect.innerHTML = '<option selected disabled value="">Pilih salah satu ruangan</option>'; // Hapus pesan "memuat"

            // Isi dropdown dengan data ruangan dari API
            rooms.forEach(room => {
                const option = document.createElement('option');
                option.value = room.id;
                option.textContent = `${room.name} (Kapasitas: ${room.capacity} orang)`;
                roomSelect.appendChild(option);
            });
        } catch (error) {
            console.error(error);
            roomSelect.innerHTML = '<option selected disabled value="">Gagal memuat ruangan</option>';
        }
    }

    // 3. EVENT LISTENER UNTUK FORM SUBMISSION
    bookingForm.addEventListener('submit', async function (event) {
        event.preventDefault(); // Cegah refresh halaman
        messageDiv.textContent = ''; // Kosongkan pesan error/sukses sebelumnya

        // Ambil semua data dari form
        const formData = new FormData(bookingForm);

        try {
            // 4. KIRIM DATA BOOKING BARU KE API
            // Panggil endpoint POST /api/bookings dengan membawa token dan data form
            const response = await fetch('http://127.0.0.1:8000/api/bookings', {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + token
                }
            });

            const data = await response.json();

            // 5. TANGANI RESPONSE DARI SERVER
            if (response.ok) {
                // Jika sukses (status 201 Created)
                messageDiv.className = 'alert alert-success';
                messageDiv.textContent = `Booking berhasil dibuat dengan ID: ${data.id}`;
                bookingForm.reset(); // Kosongkan form setelah berhasil
            } else {
                // Jika gagal (misal: 409 Conflict atau 422 Validation Error)
                messageDiv.className = 'alert alert-danger';
                messageDiv.textContent = `Gagal membuat booking: ${data.message}`;
            }
        } catch (error) {
            console.error('Error jaringan:', error);
            messageDiv.className = 'alert alert-danger';
            messageDiv.textContent = 'Tidak bisa terhubung ke server.';
        }
    });

    // 6. JALANKAN FUNGSI UNTUK MENGISI DROPDOWN SAAT HALAMAN DIBUKA
    populateRooms();
</script>
</body>
</html>