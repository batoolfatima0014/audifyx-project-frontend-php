<?php
// ---- DB Connection ----
$conn = mysqli_connect("localhost", "root", "", "batool");
if(!$conn){ die("Database connection failed"); }

$msg = "";

// ---- Form Submit ----
if($_SERVER['REQUEST_METHOD'] === 'POST'){

    // Get Text Fields
    $title = mysqli_real_escape_string($conn, $_POST['video_title']);
    $intro = mysqli_real_escape_string($conn, $_POST['video_intro']);

    // Folder structure
    $thumbFolder = "uploads/thumbnails/";
    $videoFolder = "uploads/videos/";

    if(!is_dir($thumbFolder)) mkdir($thumbFolder, 0777, true);
    if(!is_dir($videoFolder)) mkdir($videoFolder, 0777, true);

    // ---- Thumbnail Upload ----
    $thumbPath = "";
    if(!empty($_FILES['video_thumbnail']['name'])){
        $thumbName = time() . "_" . basename($_FILES['video_thumbnail']['name']);
        $thumbPath = $thumbFolder . $thumbName;
        move_uploaded_file($_FILES['video_thumbnail']['tmp_name'], $thumbPath);
    }

    // ---- Video Upload ----
    $videoPath = "";
    if(!empty($_FILES['video_file']['name'])){
        $videoName = time() . "_" . basename($_FILES['video_file']['name']);
        $videoPath = $videoFolder . $videoName;
        move_uploaded_file($_FILES['video_file']['tmp_name'], $videoPath);
    }

    // ---- Insert SQL ----
    $sql = "INSERT INTO music_video (music_title, music_intro, music_thumbnail, music_file, created_at)
            VALUES ('$title', '$intro', '$thumbPath', '$videoPath', NOW())";

    $msg = mysqli_query($conn, $sql)
        ? "Video uploaded successfully."
        : "Error: " . mysqli_error($conn);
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
<style>
    img {
        max-width: 200px;
        height: auto;
        display: block;
    }
</style>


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
                            <a href="../index.php"><i class="ik ik-bar-chart-2"></i><span>DASHBOARD</span></a>
                                </div>
                      
                                   <div class="nav-lavel">ADD NEW SONGS</div>
                                <div class="nav-item has-sub">
                                    <a href="#"><i class="ik ik-edit"></i><span>ADD NEW SONGS</span></a>
                                    <div class="submenu-content">
                                        <a href="pages/add_audio.php" class="menu-item">ADD AUDIO</a>
                                          <a href="pages/add_video.php" class="menu-item">ADD VIDEO</a>
                                        <a href="pages/add_singer.php" class="menu-item">ADD SINGER</a>
                                    </div>
                                </div>
                                   <div class="nav-lavel"> all tables</div>
                                <div class="nav-item has-sub">
                                    <a href="#"><i class="ik ik-edit"></i><span>ALL TABLES</span></a>
                                    <div class="submenu-content">
                                        <a href="pages/view_audio.php" class="menu-item">TABLE AUDIO</a>
                                          <a href="pages/view_video.php" class="menu-item">TABLE VIDEO </a>
                                        <a href="pages/edit_singer.php" class="menu-item">TABLE SINGER</a>
                                         <a href="pages/view_album.php" class="menu-item">TABLE ALBUM</a>
                                          <a href="pages/view_category.php" class="menu-item">TABLE CATEGORY</a>
                                    </div>
                                </div>
                                    <div class="nav-lavel"> all tables</div>
                                <div class="nav-item has-sub">
                                    <a href="#"><i class="ik ik-edit"></i><span>ALL edit and delete </span></a>
                                    <div class="submenu-content">
                                        <a href="pages/edit_audio.php" class="menu-item">edit AUDIO</a>
                                          <a href="pages/edit_video.php" class="menu-item">TABLE VIDEO </a>
                                        <a href="pages/edit_singer.php" class="menu-item">TABLE SINGER</a>
                                         <a href="pages/edit_album.php" class="menu-item">TABLE album</a>
                                          <a href="pages/edit_catogory.php" class="menu-item">TABLE category</a>
                                    </div>
                                </div>
                               
                               

                                <div class="nav-lavel">REGISTER DATA</div>
                                <div class="nav-item">
                                    <a href="pages/registertable.php"><i class="ik ik-credit-card"></i><span>Register User Data</span></a>
                                </div>
                             
                                  <div class="nav-lavel">ADD CATOGORIES</div>
                                <div class="nav-item">
                                    <a href="pages/add_catogory.php"><i class="ik ik-credit-card"></i><span>ADD CATOGORIES</span></a>
                                </div>

                                <div class="nav-lavel">NEW ALBUM</div>
                                <div class="nav-item">
                                    <a href="pages/add_album.php"><i class="ik ik-credit-card"></i><span>NEW ALBUM</span></a>
                                </div>
                                <div class="nav-lavel">REVIEW TABLE</div>
                                <div class="nav-item">
                                    <a href="pages/contact_table.php"><i class="ik ik-credit-card"></i><span>REVIEW TABLE</span></a>
                                </div>
                               <div class="nav-lavel">CONTACT TABLE</div>
                                <div class="nav-item">
                                    <a href="pages/contact_table.php"><i class="ik ik-credit-card"></i><span>CONTACT TABLE</span></a>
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
                <i class="ik ik-video bg-blue"></i>
                <div class="d-inline">
                    <h5>ADD VIDEO</h5>
                    <span>Upload a new video for homepage</span>
                </div>
            </div>
        </div>

        <?php if(!empty($msg)) echo "<div class='alert alert-info'>$msg</div>"; ?>

        <div class="card">
            <div class="card-header"><h3>Add Video</h3></div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <!-- Video Title -->
                    <div class="form-group mb-3">
                        <label>Video Title</label>
                        <input type="text" name="video_title" class="form-control" required>
                    </div>

                    <!-- Video Intro / Description -->
                    <div class="form-group mb-3">
                        <label>Video Intro / Description</label>
                        <textarea name="video_intro" class="form-control" rows="4"></textarea>
                    </div>

                    <!-- Video Thumbnail / Cover -->
                    <div class="form-group mb-3">
                        <label>Video Thumbnail (Cover Image)</label>
                        <input type="file" name="video_thumbnail" accept="image/*" class="form-control-file" required>
                        <img src="<?php echo $row['video_thumbnail']; ?>" class="thumbnail-img">

                    </div>

                    <!-- Video File -->
                    <div class="form-group mb-3">
                        <label>Video File</label>
                        <input type="file" name="video_file" accept="video/*" class="form-control-file" required>
                    </div>

                    <!-- Submit / Reset Buttons -->
                    <button type="submit" class="btn btn-primary">Upload Video</button>
                    <button type="reset" class="btn btn-light">Cancel</button>
                </form>
            </div>
        </div>

    </div><!-- /.container-fluid -->
</div><!-- /.main-content -->
