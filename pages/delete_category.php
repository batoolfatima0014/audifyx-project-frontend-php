<?php
// Database Connection
$conn = mysqli_connect("localhost", "root", "", "batool");
if (!$conn) {
    // Agar DB connect nahi hui toh ruk jayega
    die("DB connection failed: " . mysqli_connect_error());
}

// 1. ID Hasil Karna aur Status Initialize Karna
$category_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$status = "error"; 
$tableName = "categories"; 

if ($category_id > 0) {
    
    // --- STEP 2: Image Path Nikalna ---
    // Record delete karne se pehle, image ka path nikalna zaroori hai
    $sql_fetch_image = "SELECT category_image FROM $tableName WHERE id = $category_id";
    $result_fetch = mysqli_query($conn, $sql_fetch_image);
    
    if ($result_fetch && $row = mysqli_fetch_assoc($result_fetch)) {
        $image_path_db = $row['category_image'];
        
        // --- STEP 3: Server Se Image Hataana (UNLINK) ---
        // 'pages/' se do level upar jakar base directory tak pahunchna
        $base_path = __DIR__ . "/../"; 
        $full_image_path = $base_path . $image_path_db;
        
        // Check karein agar file path database mein मौजूद ho aur file server par exist karti ho
        if (!empty($image_path_db) && file_exists($full_image_path) && is_file($full_image_path)) {
            // unlink() file ko delete karta hai
            unlink($full_image_path); 
        }

        // --- STEP 4: Database Record Delete Karna ---
        $sql_delete = "DELETE FROM $tableName WHERE id = $category_id";
        
        if (mysqli_query($conn, $sql_delete)) {
            $status = "success"; 
        } else {
            $status = "db_error"; 
        }

    } else {
        // Agar record DB mein nahi mila
        $status = "not_found"; 
    }
} else {
    // Agar ID URL mein provide nahi ki gayi
    $status = "id_missing"; 
}

// 5. Database Connection Close Karna
mysqli_close($conn);

// 6. Redirect aur Status Message
// View Category page par wapas bhej dein
$redirect_url = "view_category.php?delete_status=";

if ($status == "success") {
    header("Location: " . $redirect_url . "success");
} elseif ($status == "not_found") {
    header("Location: " . $redirect_url . "not_found");
} else {
    // db_error, id_missing, ya koi aur error
    header("Location: " . $redirect_url . "error");
}
exit;
?>