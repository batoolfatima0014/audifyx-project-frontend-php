<?php
// 1. Database Connection
$conn = mysqli_connect("localhost","root","","batool"); 
if(!$conn) {
    die("DB connection failed: " . mysqli_connect_error());
}

// 2. ID Hasil Karna (URL se)
$id = (int)($_GET['id'] ?? 0); 

$status = "error"; 
$tableName = "music_video"; // ⭐ Table name change kiya gaya ⭐

if ($id > 0) {
    
    // --- STEP 1: Files Ke Paths Nikalna ---
    // Ab 'music_video' table mein dhoondhega
    $result = mysqli_query($conn, "SELECT music_thumbnail, music_file FROM $tableName WHERE id=$id");
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        
        // --- STEP 2: Server Se Files Hataana (UNLINK) ---
        // Yahan files ko server se delete kiya jayega
        $thumb = $row['music_thumbnail'];
        $video = $row['music_file'];

        // Thumbnail file delete
        if(!empty($thumb) && file_exists($thumb) && !is_dir($thumb)) {
            unlink($thumb); 
        }
        
        // Video file delete
        if(!empty($video) && file_exists($video) && !is_dir($video)) {
            unlink($video); 
        }
        
        // --- STEP 3: Record Hataana (DELETE Query) ---
        // Ab 'music_video' table se record delete hoga
        if (mysqli_query($conn, "DELETE FROM $tableName WHERE id=$id")) {
            $status = "success"; 
        } else {
            $status = "db_error"; 
        }

    } else {
        // Agar record nahi mila
        $status = "not_found"; 
    }
}

// 4. Redirect aur Message
if ($status == "success") {
    // Agar sab theek ho, toh view page par success message ke saath redirect karein
    header("Location: view_videos.php?delete_status=success");
} elseif ($status == "not_found") {
    // Agar record na mile, toh error message ke saath redirect karein
    header("Location: view_videos.php?delete_status=not_found");
} else {
    // Agar koi aur error ho
    header("Location: view_videos.php?delete_status=error");
}
exit;
?>