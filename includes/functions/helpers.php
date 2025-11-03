<?php
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function formatPrice($price) {
    return number_format($price, 2, ',', ' ') . ' €';
}

function getCurrentDateTime() {
    return date('Y-m-d H:i:s');
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function uploadImage($file, $target_dir) {
    $target_file = $target_dir . basename($file["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    // Vérifier si le fichier est une image
    $check = getimagesize($file["tmp_name"]);
    if($check === false) {
        return "Le fichier n'est pas une image.";
    }
    
    // Vérifier la taille du fichier
    if ($file["size"] > MAX_FILE_SIZE) {
        return "Désolé, votre fichier est trop volumineux.";
    }
    
    // Autoriser certains formats
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
        return "Désolé, seuls les fichiers JPG, JPEG, PNG & GIF sont autorisés.";
    }
    
    // Générer un nom unique
    $new_filename = uniqid() . '.' . $imageFileType;
    $target_file = $target_dir . $new_filename;
    
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return $new_filename;
    } else {
        return "Désolé, une erreur est survenue lors du téléchargement.";
    }
}
?>