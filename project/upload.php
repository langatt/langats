<?php
// Create uploads directory if it doesn't exist
$uploadDir = "uploads/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Allowed file types
$allowedTypes = ['pdf', 'jpg', 'jpeg', 'png'];

// Function to handle upload
function uploadFile($fileInputName, $uploadDir, $allowedTypes) {
    if (isset($_FILES[$fileInputName]) && $_FILES[$fileInputName]['error'] === 0) {

        $fileName = $_FILES[$fileInputName]['name'];
        $fileTmp  = $_FILES[$fileInputName]['tmp_name'];
        $fileExt  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if (!in_array($fileExt, $allowedTypes)) {
            die("Invalid file type for $fileInputName");
        }

        // Rename file to avoid overwriting
        $newFileName = $fileInputName . "_" . time() . "." . $fileExt;
        $destination = $uploadDir . $newFileName;

        if (move_uploaded_file($fileTmp, $destination)) {
            return "Uploaded successfully: $newFileName<br>";
        } else {
            die("Failed to upload $fileInputName");
        }
    }
    return "";
}

// Upload both files
echo uploadFile("kcse", $uploadDir, $allowedTypes);
echo uploadFile("kcpe", $uploadDir, $allowedTypes);
?>
