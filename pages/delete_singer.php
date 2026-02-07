<?php
// Ensure this is the very first thing in the file if you are troubleshooting
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// Database Connection
$conn = mysqli_connect("localhost", "root", "", "batool");
if (!$conn) {
    // Agar DB connect nahi hui toh yahan ruk jayega
    die("DB Failed: Could not connect to database.");
}

$singer_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($singer_id > 0) {
    // 1. Image Path Fetch karna
    $sql_fetch_image = "SELECT singer_image FROM singers WHERE id = $singer_id";
    $result_fetch = mysqli_query($conn, $sql_fetch_image);
    
    if ($result_fetch && $row = mysqli_fetch_assoc($result_fetch)) {
        $image_path_db = $row['singer_image'];
        
        // 2. File ko Server se Delete karna
        // __DIR__ . "/../" = C:\wordpress\htdocs\vision\pages\ + /../ = C:\wordpress\htdocs\vision\
        $full_image_path = __DIR__ . "/../" . $image_path_db;
        
        // Ensure path is valid and file exists before attempting unlink
        if (!empty($image_path_db) && file_exists($full_image_path) && is_file($full_image_path)) {
            // unlink() file ko delete karta hai
            unlink($full_image_path); 
        }

        // 3. Database Record ko Delete karna
        $sql_delete = "DELETE FROM singers WHERE id = $singer_id";
        
        if (mysqli_query($conn, $sql_delete)) {
            // Database record successfully deleted
            // Optionally set a success message here using session
        } else {
            // Database delete fail ho gaya
            // Error logging yahan ho sakti hai
        }

    } 
    // Agar ID valid thi, to hum waise bhi aage badh kar redirect kar denge.

}

mysqli_close($conn);

// 4. Redirection (Delete hone ke baad hamesha list page par bhej dein)
header("Location: view_singer.php");
exit(); // Hamesha redirection ke baad exit() ka istemal karein
?>