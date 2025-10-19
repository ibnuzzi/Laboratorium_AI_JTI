<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Anggota Lab AI - JTI Polinema</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/navbar.css">
    <link rel="stylesheet" href="../css/footer.css">
</head>
<body>  

    <?php include '../layouts/navbar.html'; ?>

    <div class="container">
        <div class="header">
            <h2>Formulir Pendaftaran Anggota</h2>
            <p>Laboratorium Artificial Intelligence - JTI Polinema</p>
        </div>

        <form id="registrationForm" action="../php/process.php" method="POST">
            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input type="text" id="name" name="name">
                <small class="error-message" id="nameError"></small>
            </div>
            
            <div class="form-group">
                <label for="email">Alamat Email</label>
                <input type="email" id="email" name="email">
                <small class="error-message" id="emailError"></small>
            </div>

            <div class="form-group">
                <label for="nim">NIM (Nomor Induk Mahasiswa)</label>
                <input type="number" id="nim" name="nim">
                <small class="error-message" id="nimError"></small>
            </div>

            <div class="form-group">
                <label for="phone">Nomor WhatsApp</label>
                <input type="number" id="phone" name="phone" placeholder="Contoh: 081234567890">
                <small class="error-message" id="phoneError"></small>
            </div>

            <div class="form-group">
                <label for="prodi">Program Studi</label>
                <select id="prodi" name="prodi">
                    <option value="">-- Pilih Prodi --</option>
                    <option value="D4-Teknik Informatika">D4-Teknik Informatika</option>
                    <option value="D4-SIB">D4-Sistem Informasi Bisnis</option>
                </select>
                <small class="error-message" id="prodiError"></small>
            </div>
            
            <div class="form-group">
                <label for="semester">Semester</label>
                <select id="semester" name="semester">
                    <option value="">-- Pilih Semester --</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                    <option value="6">6</option>
                </select>
                <small class="error-message" id="semesterError"></small>
            </div>
            
            <div class="form-group">
                <label for="reason">Alasan Bergabung</label>
                <textarea id="reason" name="reason" rows="4"></textarea>
                <small class="error-message" id="reasonError"></small>
            </div>

            <button type="submit" id="submitBtn">Daftar Sekarang</button>
        </form>
    </div>

    <?php include '../layouts/footer.html'; ?>

    <script src="../jquery/jquery-3.7.1.js"></script>
    <script src="../js/script.js"></script>
</body>
</html>