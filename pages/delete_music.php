<?php
// DB Connection
$conn = mysqli_connect("localhost","root","","batool");
if(!$conn){ die("DB Failed"); }

// Get ID from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($id == 0){ die("Invalid ID"); }

// Get file paths from DB
$sql = "SELECT music_file, music_thumbnail FROM music_audio WHERE id=$id";
$res = mysqli_query($conn, $sql);
if($res && mysqli_num_rows($res) > 0){
    $row = mysqli_fetch_assoc($res);

    // Delete audio file
    if(!empty($row['music_file']) && file_exists($row['music_file'])){
        unlink($row['music_file']);
    }

    // Delete thumbnail image
    if(!empty($row['music_thumbnail']) && file_exists($row['music_thumbnail'])){
        unlink($row['music_thumbnail']);
    }
}

// Delete record from DB
$sql_delete = "DELETE FROM music_audio WHERE id=$id";
mysqli_query($conn, $sql_delete);

// Redirect back to view page
header("Location: view_audio.php");
exit;
?>
