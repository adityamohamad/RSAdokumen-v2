<?php
    $tujuan = $_POST['tujuan'];
    $subjek = $_POST['subjek'];
    $pesan = $_POST['pesan'];

    // Load PHPMailer
    require_once "classes/class.phpmailer.php";
    $mail = new PHPMailer;

    // Konfigurasi SMTP
    $mail->IsSMTP();
    $mail->SMTPSecure = 'ssl';
    $mail->Host = "smtp.gmail.com";
    $mail->SMTPDebug = 2;
    $mail->Port = 465;
    $mail->SMTPAuth = true;
    $mail->Username = "adityamohamad10@gmail.com";
    $mail->Password = "wlhadwggblhyjqjv";
    $mail->SetFrom("adityamohamad10@gmail.com", "PT Puntang Panting");
    $mail->Subject = $subjek;
    $mail->AddAddress($tujuan);
    $mail->MsgHTML($pesan);

    // Kirim email
    if ($mail->Send()) {
        echo "<script>alert('Kirim Pesan Sukses')</script>";
        echo "<meta http-equiv='refresh' content='0; url=key_generate.php'>";
    } else {
        echo "<script>alert('GAGAL')</script>";
        echo "<meta http-equiv='refresh' content='0; url=key_generate.php'>";
    }
?>
