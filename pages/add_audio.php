<?php
// ---- DB Connection ----
$conn = mysqli_connect("localhost","root","","batool");
if(!$conn){ die("Database connection failed"); }

// ---- Form Submit ----
if($_SERVER['REQUEST_METHOD']=='POST'){

    $title = $_POST['music_title'];
    $intro = $_POST['music_intro'];

    // Simple upload function
    function uploadFile($fileInputName, $folderName){
        if(isset($_FILES[$fileInputName]) && $_FILES[$fileInputName]['name']!=""){

            // Create folder if not exists
            if(!is_dir("uploads/$folderName")){
                mkdir("uploads/$folderName", 0755, true);
            }

            $file = $_FILES[$fileInputName];
            $fileName = time()."_".basename($file['name']);
            $filePath = "uploads/$folderName/".$fileName;

            move_uploaded_file($file['tmp_name'], $filePath);

            return $filePath;
        }
        return "";
    }

    // Upload thumbnail
    $thumbPath = uploadFile('music_thumbnail', 'thumbnails');

    // Upload audio file
    $audioPath = uploadFile('music_file', 'audio');

    // ---- Insert into DB ----
    $sql = "INSERT INTO music_audio (music_title, music_intro, music_thumbnail, music_file, created_at)
            VALUES ('$title','$intro','$thumbPath','$audioPath', NOW())";

    if(mysqli_query($conn,$sql)){
        echo "<script>alert('Music Added Successfully');</script>";
    } else {
        echo "Database Error: ".mysqli_error($conn);
    }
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
                        <i class="ik ik-calendar bg-blue"></i>
                        <div class="d-inline">
                            <h5>ADD MUSIC</h5>
                            <span>Create a new event for homepage</span>
                        </div>
                    </div>
                </div>

                <?php if(!empty($msg)) echo "<div class='alert alert-info'>$msg</div>"; ?>

              <div class="card">
    <div class="card-header"><h3>Add Music Audio</h3></div>
    <div class="card-body">
        <form method="post" enctype="multipart/form-data" >
            <!-- Music Title -->
            <div class="form-group mb-3">
                <label>Music Title</label>
                <input type="text" name="music_title" class="form-control" required>
            </div>

            <!-- Music Intro / Description -->
            <div class="form-group mb-3">
                <label>Music Intro / Description</label>
                <textarea name="music_intro" class="form-control" rows="4"></textarea>
            </div>

            <!-- Music Thumbnail / Cover -->
            <div class="form-group mb-3">
                <label>Music Thumbnail (Cover Image)</label>
                <input type="file" name="music_thumbnail" accept="image/*" class="form-control-file" required>
            </div>

            <!-- Music Audio File -->
            <div class="form-group mb-3">
                <label>Music File (Audio)</label>
                <input type="file" name="music_file" accept="audio/*" class="form-control-file" required>
            </div>

            <!-- Submit / Reset Buttons -->
            <button type="submit" class="btn btn-primary">Upload Music</button>
            <button type="reset" class="btn btn-light">Cancel</button>
        </form>
    </div>
</div>


            </div><!-- /.container-fluid -->
        </div><!-- /.main-content -->
    </div><!-- /.page-wrap -->
</div><!-- /.wrapper -->

<!-- ======== JS ======== -->
<script src="../plugins/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="../dist/js/theme.min.js"></script>
</body>
</html>
