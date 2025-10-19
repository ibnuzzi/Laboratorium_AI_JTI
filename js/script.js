$(document).ready(function() {
    // Menangkap event 'submit' pada formulir
    $('#registrationForm').on('submit', function(event) {
        // Mencegah perilaku default form (yang akan me-reload halaman)
        event.preventDefault();

        let isValid = true;
        $('.error-message').text(''); 

        if ($('#name').val().trim() === '') {
            $('#nameError').text('Nama tidak boleh kosong.');
            isValid = false;
        }

        let email = $('#email').val().trim();
        let emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;
        if (email === '') {
            $('#emailError').text('Email tidak boleh kosong.');
            isValid = false;
        } else if (!emailPattern.test(email)) {
            $('#emailError').text('Format email tidak valid.');
            isValid = false;
        }

        if ($('#nim').val().trim() === '') {
            $('#nimError').text('NIM tidak boleh kosong.');
            isValid = false;
        }

        if ($('#phone').val().trim() === '') {
            $('#phoneError').text('Nomor WhatsApp tidak boleh kosong.');
            isValid = false;
        }

        if ($('#prodi').val() === '') {
            $('#prodiError').text('Silakan pilih Program Studi.');
            isValid = false;
        }

        if ($('#semester').val() === '') {
            $('#semesterError').text('Silakan pilih Semester.');
            isValid = false;
        }

        if ($('#reason').val().trim().length < 10) {
            $('#reasonError').text('Alasan harus lebih dari 10 karakter.');
            isValid = false;
        }

        if (!isValid) {
            return;
        }

        // --- TAHAP PENGIRIMAN DATA (AJAX) ---

        // Ambil semua data dari formulir
        let formData = $(this).serialize();

        $.ajax({
            type: 'POST',
            url: '../php/process.php',
            data: formData,
            dataType: 'json', 

            success: function(response) {
                if (response.status === 'success') {

                    let pendaftar = JSON.parse(localStorage.getItem('pendaftar')) || [];

                    pendaftar.push(response.data);

                    localStorage.setItem('pendaftar', JSON.stringify(pendaftar));

                    alert('Pendaftaran berhasil! Data Anda telah disimpan.');
                    $('#registrationForm')[0].reset(); // Mengosongkan semua isian form

                } else {
                    alert('Terjadi kesalahan: ' + response.message);
                }
            },
            error: function() {
                alert('Tidak dapat terhubung ke server. Silakan coba lagi nanti.');
            }
        });
    });
});