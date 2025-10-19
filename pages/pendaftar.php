<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Data Pendaftar</title>
    <link rel="stylesheet" href="../css/table.css"> 
</head>
<body class="body-sidebar">
    <?php
    $currentPage = 'pendaftar';
    include '../layouts/sidebar.php'; 
    ?>

    <main class="main-content">
        <header class="main-header">
            <h1>Pendaftaran Anggota</h1>
            <p>Menu untuk melihat data pendaftar Lab AI Polinema.</p>
        </header>
        
        <div class="content-body">
            <h2>Data Pendaftar Laboratorium AI</h2>
            
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>NIM</th>
                            <th>Nama Lengkap</th>
                            <th>Prodi</th>
                            <th>Semester</th>
                            <th>Email</th>
                            <th>Alasan</th>
                        </tr>
                    </thead>
                    <tbody id="pendaftarTableBody">
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
    $(document).ready(function() {
        // 1. Ambil data dari Local Storage
        const pendaftar = JSON.parse(localStorage.getItem('pendaftar')) || [];
        const tableBody = $('#pendaftarTableBody');

        // 2. Cek apakah ada data yang tersimpan
        if (pendaftar.length > 0) {
            // 3. Jika ada, loop setiap data dan buat baris tabel (<tr>)
            $.each(pendaftar, function(index, member) {
                let row = `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${member.nim}</td>
                        <td>${member.nama}</td>
                        <td>${member.prodi}</td>
                        <td>${member.semester}</td>
                        <td>${member.email}</td>
                        <td>${member.alasan}</td>
                    </tr>
                `;
                tableBody.append(row);
            });
        } else {
            // 4. Jika Local Storage kosong, tampilkan pesan
            let noDataRow = '<tr><td colspan="7" style="text-align:center;">Belum ada data pendaftar yang tersimpan.</td></tr>';
            tableBody.append(noDataRow);
        }
    });
    </script>
</body>
</html>