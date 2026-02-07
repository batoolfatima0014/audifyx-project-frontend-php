<?php
// ---------- DB Connection ----------
$conn = mysqli_connect("localhost", "root", "", "batool");
if (!$conn) {
    die("Database Connection Failed");
}

$msg = "";

if (isset($_POST['save_album'])) {

    // ---------- Form Data ----------
    $album_name  = mysqli_real_escape_string($conn, $_POST['album_name']);
    $album_desc  = mysqli_real_escape_string($conn, $_POST['album_desc']);
    $album_slug  = strtolower(str_replace(" ", "-", $album_name));
    $category_id = NULL; 

    // 1. LOCAL PATH (Physical location, using __DIR__ which is correct for pages/ folder)
    $img_dir_local   = __DIR__ . "/uploads/thumbnails/"; 
    $audio_dir_local = __DIR__ . "/uploads/audio/";     

    // 2. PUBLIC/DB PATH (Path that index.php will use from the root)
    $img_dir_db   = "pages/uploads/thumbnails/"; 
    $audio_dir_db = "pages/uploads/audio/";     

    // Create folders if they don't exist 
    if (!is_dir($img_dir_local)) {
         mkdir($img_dir_local, 0777, true);
    }
    if (!is_dir($audio_dir_local)) {
        mkdir($audio_dir_local, 0777, true);
    }

    // ---------- Album Image ----------
    $album_image_db = "";
    if (!empty($_FILES['album_image']['name'])) {
        // 🛑 FIX: فائل نام سے اسپیس اور غیر محفوظ کریکٹرز ہٹائیں
        $original_name = basename($_FILES['album_image']['name']);
        $safe_name = str_replace([' ', '%', '#', '&'], '_', $original_name); // Space/symbols ko underscore se badalna
        
        $img_name = time() . "_" . $safe_name;
        
        // Local file path
        move_uploaded_file($_FILES['album_image']['tmp_name'], $img_dir_local . $img_name);
        
        // DB Path
        $album_image_db = $img_dir_db . $img_name;
    }

    // ---------- Audio Files ----------
    $audio_db = [];
    for ($i = 1; $i <= 5; $i++) {
        $audio_db[$i] = "";
        if (!empty($_FILES["album_music_$i"]['name'])) {
            
            // 🛑 FIX: Audio فائل نام کو بھی محفوظ بنائیں
            $original_audio_name = basename($_FILES["album_music_$i"]['name']);
            $safe_audio_name = str_replace([' ', '%', '#', '&'], '_', $original_audio_name);
            
            $audio_name = time() . "_" . $safe_audio_name;
            
            move_uploaded_file($_FILES["album_music_$i"]['tmp_name'], $audio_dir_local . $audio_name);
            
            // DB Path
            $audio_db[$i] = $audio_dir_db . $audio_name;
        }
    }

    // ---------- Insert Query ----------
    $sql = "INSERT INTO albums
    (album_name, album_slug, category_id, album_image, album_desc,
     album_music_1, album_music_2, album_music_3, album_music_4, album_music_5)
    VALUES (
    '$album_name','$album_slug',NULL,'$album_image_db','$album_desc',
    '{$audio_db[1]}','{$audio_db[2]}','{$audio_db[3]}','{$audio_db[4]}','{$audio_db[5]}'
    )";

    if (mysqli_query($conn, $sql)) {
        $msg = "Album Added Successfully";
    } else {
        $msg = "Error: " . mysqli_error($conn);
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
                            <a href="../index.php"><i class="ik ik-bar-chart-2"></i><span>Dashboard</span></a>
                        </div>

                        <div class="nav-lavel">Event Schedule</div>
                        <div class="nav-item has-sub">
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
                <i class="ik ik-disc bg-purple"></i>
                <div class="d-inline">
                    <h5>Add Album</h5>
                    <span>Add a new album to display on homepage</span>
                </div>
            </div>
        </div>

        <?php if(!empty($msg)) echo "<div class='alert alert-info'>$msg</div>"; ?>

        <div class="card">
            <div class="card-header"><h3>Add Album</h3></div>

            <div class="card-body">
                <?php
                // Fetch categories for dropdown
                $catQ = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name ASC");
                ?>
                <form method="post" enctype="multipart/form-data">

                    <!-- Album Name -->
                    <div class="form-group mb-3">
                        <label>Album Name</label>
                        <input type="text" name="album_name" class="form-control" required>
                    </div>

                   
                    <!-- Album Description -->
                    <div class="form-group mb-3">
                        <label>Description</label>
                        <textarea name="album_desc" class="form-control" rows="4"></textarea>
                    </div>

                    <!-- Album Image -->
                    <div class="form-group mb-3">
                        <label>Album Cover / Thumbnail</label>
                        <input type="file" name="album_image" accept="image/*" class="form-control-file">
                    </div>

            <div class="form-group mb-3">
                <label> album Music  </label>
                <input type="file" name="album_music_1" accept="audio/*" class="form-control-file" required>
            </div>

            <div class="form-group mb-3">
                <label> album Music  </label>
                <input type="file" name="album_music_2" accept="audio/*" class="form-control-file" required>
            </div>

            <div class="form-group mb-3">
                <label> album Music  </label>
                <input type="file" name="album_music_3" accept="audio/*" class="form-control-file" required>
            </div>

            <div class="form-group mb-3">
                <label> album Music  </label>
                <input type="file" name="album_music_4" accept="audio/*" class="form-control-file" required>
            </div>

            <div class="form-group mb-3">
                <label> album Music  </label>
                <input type="file" name="album_music_5" accept="audio/*" class="form-control-file" required>
            </div>
                    <button type="submit" class="btn btn-primary" name="save_album">Add Album</button>


                    <button type="reset" class="btn btn-light">Cancel</button>

                </form>
            </div>
        </div>

    </div>
</div>
