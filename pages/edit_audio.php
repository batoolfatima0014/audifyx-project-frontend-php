<?php
// PHP Script: edit_audio.php

// 1. Connection
$conn = mysqli_connect("localhost","root","","batool");
if(!$conn) die("DB connection failed");

// 2. Initial Data Fetch
$id = $_GET['id'] ?? 0;
$result = mysqli_query($conn,"SELECT * FROM music_audio WHERE id=$id");
$row = mysqli_fetch_assoc($result); // $row will be NULL if record not found

$msg = ""; // Message variable initialize

// Handle form submit, ONLY if a valid record ($row) exists
if($_SERVER['REQUEST_METHOD']=='POST' && $row){
    
    // --- SECURITY FIX: Escape strings to prevent SQL Injection ---
    // User input ko database mein dalne se pehle safe kiya gaya hai.
    $title = mysqli_real_escape_string($conn, $_POST['music_title']);
    $intro = mysqli_real_escape_string($conn, $_POST['music_intro']);
    // -----------------------------------------------------------

    // Thumbnail Handling (Same as original logic)
    $thumb = $row['music_thumbnail'];
    if(!empty($_FILES['music_thumbnail']['name'])){
        if(file_exists($thumb) && !is_dir($thumb)) unlink($thumb);
        $thumb = "uploads/thumbnails/".time()."_".$_FILES['music_thumbnail']['name'];
        move_uploaded_file($_FILES['music_thumbnail']['tmp_name'],$thumb);
    }

    // Audio Handling (Same as original logic)
    $audio = $row['music_file'];
    if(!empty($_FILES['music_file']['name'])){
        if(file_exists($audio) && !is_dir($audio)) unlink($audio);
        $audio = "uploads/audio/".time()."_".$_FILES['music_file']['name'];
        move_uploaded_file($_FILES['music_file']['tmp_name'],$audio);
    }
    
    // Database Update Query using secured variables
    $update_query = "UPDATE music_audio SET music_title='$title', music_intro='$intro', music_thumbnail='$thumb', music_file='$audio' WHERE id=$id";
    
    if (mysqli_query($conn, $update_query)) {
        $msg = "Record updated successfully!";
    } else {
        $msg = "Error updating record: " . mysqli_error($conn);
    }

    // Refresh data
    $row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM music_audio WHERE id=$id"));
}
?>




<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<title>Add Event | Admin Panel</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="icon" href="../favicon.ico" type="image/x-icon" />
<link href="https://fonts.googleapis.com/css?family=Nunito+Sans:300,400,600,700,800" rel="stylesheet">
<link rel="stylesheet" href="../plugins/bootstrap/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="../plugins/fontawesome-free/css/all.min.css">
<link rel="stylesheet" href="../plugins/ionicons/dist/css/ionicons.min.css">
<link rel="stylesheet" href="../plugins/icon-kit/dist/css/iconkit.min.css">
<link rel="stylesheet" href="../plugins/perfect-scrollbar/css/perfect-scrollbar.css">
<link rel="stylesheet" href="../dist/css/theme.min.css">
<script src="../src/js/vendor/modernizr-2.8.3.min.js"></script>
</head>

<body>
<div class="wrapper">
    <!-- ======== HEADER ======== -->
    <header class="header-top" header-theme="light">
        <div class="container-fluid">
            <div class="d-flex justify-content-between">
                <div class="top-menu d-flex align-items-center">
                    <button type="button" class="btn-icon mobile-nav-toggle d-lg-none"><span></span></button>
                    <div class="header-search">
                        <div class="input-group">
                            <span class="input-group-addon search-close"><i class="ik ik-x"></i></span>
                            <input type="text" class="form-control">
                            <span class="input-group-addon search-btn"><i class="ik ik-search"></i></span>
                        </div>
                    </div>
                    <button type="button" id="navbar-fullscreen" class="nav-link"><i class="ik ik-maximize"></i></button>
                </div>
                <div class="top-menu d-flex align-items-center">
                    <!-- 🔔 Notification / user dropdowns (same as booking page) -->
                    <div class="dropdown">
                        <a class="dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img class="avatar" src="../img/user.jpg" alt=""></a>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                            <a class="dropdown-item" href="profile.php"><i class="ik ik-user dropdown-icon"></i> Profile</a>
                            <a class="dropdown-item" href="login.php"><i class="ik ik-power dropdown-icon"></i> Logout</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="page-wrap">
        <!-- ======== SIDEBAR ======== -->
        <div class="app-sidebar colored">
            <div class="sidebar-header">
                <a class="header-brand" href="index.php">
                    <div class="logo">
                        <h4 class="text-logo">Gleam <span>&</span> Gather</h4>
                    </div>
                </a>
                <button type="button" class="nav-toggle"><i data-toggle="expanded" class="ik ik-toggle-right toggle-icon"></i></button>
                <button id="sidebarClose" class="nav-close"><i class="ik ik-x"></i></button>
            </div>

            <div class="sidebar-content">
                <div class="nav-container">
                    <nav id="main-menu-navigation" class="navigation-main">
                        <div class="nav-lavel">Navigation</div>
                        <div class="nav-item">
                            <a href="../index.php"><i class="ik ik-bar-chart-2"></i><span>Dashboard</span></a>
                        </div>

                        <div class="nav-lavel">Event Schedule</div>
                        <div class="nav-item has-sub">
                            <a href="#"><i class="ik ik-edit"></i><span>Event Schedule</span></a>
                            <div class="submenu-content">
                                <a href="add-event.php" class="menu-item">Add Event Details</a>
                                <a href="table-bootstrap.php" class="menu-item">View All Details</a>
                            </div>
                        </div>

                        <div class="nav-lavel">Register User Data</div>
                        <div class="nav-item">
                            <a href="pages/registertable.php"><i class="ik ik-credit-card"></i><span>Register User Data</span></a>
                        </div>

                        <div class="nav-lavel">All Booking Details</div>
                        <div class="nav-item">
                            <a href="pages/booking.php"><i class="ik ik-credit-card"></i><span>Booking Details</span></a>
                        </div>

                        <div class="nav-lavel">Client feedback</div>
                        <div class="nav-item">
                            <a href="table-bootstrap.php"><i class="ik ik-credit-card"></i><span>Client feedback</span></a>
                        </div>
                    </nav>
                </div>
            </div>
        </div><!-- /.app-sidebar -->
             <!-- ======== MAIN CONTENT ======== -->
<div class="main-content">
    <div class="container-fluid">

        <div class="page-header">
            <div class="page-header-title">
                <i class="ik ik-user bg-blue"></i>
                <div class="d-inline">
                    <h5>Add Singer</h5>
                    <span>Add a new artist to display on homepage</span>
                </div>
            </div>
        </div>

        <?php if(!empty($msg)) echo "<div class='alert alert-info'>$msg</div>"; ?>

        <div class="card">
            <div class="card-header"><h3>Add audio</h3></div>
            <div class="card-body">
                
<form method="post" enctype="multipart/form-data">
    <label>Title</label>
    <input type="text" name="music_title" value="<?php echo $row['music_title'] ?? ''; ?>"><br><br>

    <label>Description</label>
    <textarea name="music_intro"><?php echo $row['music_intro'] ?? ''; ?></textarea><br><br>

    <label>Current Thumbnail</label><br>
    <img src="<?php echo $row['music_thumbnail'] ?? ''; ?>" width="100"><br>
    <input type="file" name="music_thumbnail"><br><br>

    <label>Current Audio</label><br>
    <audio controls>
        <source src="<?php echo $row['music_file'] ?? ''; ?>" type="audio/mp3">
    </audio><br>
    <input type="file" name="music_file"><br><br>

    <button type="submit">Update</button>
</form>
      </div>
        </div>

    </div>
</div>

