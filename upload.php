<?php
$uploadDir = 'uploads/';
$imageFileType = strtlower(pathinfo($_FILES['fileToUpload']['name'], PATHINFO_EXTENSION));
$allowedTypes = ['jpg', 'png', 'jpeg'];

// Untuk memeriksa apakah gambar terupload atau tidak
if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_FILES['fileToUpload'])) {

// Memeriksa gambar asli atau tidak
$check = getimagesize($_FILES['fileToUpload']['tmp_name']);

// Memeriksa apakah sesuai format gambar yang diperbolehkan
if ($check !== false && in_array($imageFileType, $allowedTypes)){

// Memeriksa nama asli gambar yang tersimpan dengan format angka untuk menghindari duplikasi nama
    $files = glob($uploadDir. "*.*");
    $highestNumber = 0;
    foreach($files as $file) {
        $filename = pathinfo($file, PATHINFO_FILENAME);
        if (is_numeric($filename) && $fiename > $highestNumber) {
            $highestNumber = (int) $filename;
            }
        }
        // Menyimpan gambar dengan angka tertinggi + 1 dari file yang ada didalam folder uploads
        $newFileName = ($highestNumber + 1) . "." $imageFiletype;
        $targetFile = $uploadDir . $newFileName;

        if (move_upload_file($_FILES['fileToUpload']['tmp_name'], $targetFile)) {
            echo "File uploaded succesfully as " . $newFileName;
        } else {
            echo "Error uploading file";
        }
    } else {
        echo "File is not valid image format/allowed";
    }
}
?>