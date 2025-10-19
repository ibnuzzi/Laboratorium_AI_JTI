<?php
header('Content-Type: application/json');

$response = [
    'status' => 'error',
    'message' => 'Permintaan tidak valid.'
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST['name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $nim = htmlspecialchars($_POST['nim'] ?? '');
    $phone = htmlspecialchars($_POST['phone'] ?? '');
    $prodi = htmlspecialchars($_POST['prodi'] ?? '');
    $semester = htmlspecialchars($_POST['semester'] ?? '');
    $reason = htmlspecialchars($_POST['reason'] ?? '');

    if (!empty($name) && !empty($email) && !empty($nim) && filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $new_member_data = [
            'nama' => $name,
            'email' => $email,
            'nim' => $nim,
            'phone' => $phone,
            'prodi' => $prodi,
            'semester' => $semester,
            'alasan' => $reason
        ];

        $response = [
            'status' => 'success',
            'message' => 'Data berhasil diproses.',
            'data' => $new_member_data 
        ];

    } else {
        $response['message'] = 'Data yang dikirim tidak lengkap atau tidak valid.';
    }
}

echo json_encode($response);
exit();
?>