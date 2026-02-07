<?php
$conn = mysqli_connect("localhost","root","","batool");
if(!$conn){ die("DB Error"); }

$id = $_GET['id'];
$get = mysqli_query($conn,"SELECT * FROM albums WHERE id='$id'");
$row = mysqli_fetch_assoc($get);

$msg = "";

if(isset($_POST['update_album'])){

    $album_name  = $_POST['album_name'];
    $category_id = $_POST['category_id'];
    $album_desc  = $_POST['album_desc'];
    $album_slug  = strtolower(str_replace(" ","-",$album_name));

    // 1. LOCAL PATH (uploads folder is inside pages/)
    $img_dir_local = "uploads/thumbnails/"; // FIX
    $audio_dir_local = "uploads/audio/";     // FIX
    
    // 2. PUBLIC/DB PATH 
    $img_dir_db = "pages/uploads/thumbnails/"; // FIX
    $audio_dir_db = "pages/uploads/audio/"; // FIX

    // ----- Album Image -----
    $album_image = $row['album_image'];
    if(!empty($_FILES['album_image']['name'])){
        $new_img_name = time()."_".$_FILES['album_image']['name'];
        move_uploaded_file($_FILES['album_image']['tmp_name'], $img_dir_local . $new_img_name);
        $album_image = $img_dir_db . $new_img_name;
    }

    // ----- Audio Files -----
    for($i=1; $i<=5; $i++){
        ${"album_music_$i"} = $row["album_music_$i"]; 
        if(!empty($_FILES["album_music_$i"]['name'])){
            $new_audio_name = time()."_".$_FILES["album_music_$i"]['name'];
            move_uploaded_file($_FILES["album_music_$i"]['tmp_name'], $audio_dir_local . $new_audio_name);
            ${"album_music_$i"} = $audio_dir_db . $new_audio_name;
        }
    }
    
    // ----- Update Query -----
    $update_sql = "UPDATE albums SET 
        album_name='$album_name', 
        category_id='$category_id', 
        album_desc='$album_desc', 
        album_slug='$album_slug', 
        album_image='$album_image', 
        album_music_1='{$album_music_1}', 
        album_music_2='{$album_music_2}', 
        album_music_3='{$album_music_3}', 
        album_music_4='{$album_music_4}', 
        album_music_5='{$album_music_5}' 
        WHERE id='$id'";

    if(mysqli_query($conn, $update_sql)){
        $msg = "Album Updated Successfully";
        // Re-fetch data after update
        $get = mysqli_query($conn,"SELECT * FROM albums WHERE id='$id'");
        $row = mysqli_fetch_assoc($get);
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
        
        <div class="card">
            <div class="card-header"><h3>Add audio</h3></div>
            <div class="card-body">
                
<h3>Edit Album</h3>

<?php if($msg!="") echo "<p>$msg</p>"; ?>

<form method="post" enctype="multipart/form-data">

    <label>Album Name</label><br>
    <input type="text" name="album_name" value="<?php echo $row['album_name']; ?>" required><br><br>

    <label>Category</label><br>
    <select name="category_id">
        <?php
        $cats = mysqli_query($conn,"SELECT * FROM categories");
        while($c = mysqli_fetch_assoc($cats)){
        ?>
            <option value="<?php echo $c['id']; ?>"
                <?php if($row['category_id']==$c['id']) echo "selected"; ?>>
                <?php echo $c['category_name']; ?>
            </option>
        <?php } ?>
    </select><br><br>

    <label>Description</label><br>
    <textarea name="album_desc"><?php echo $row['album_desc']; ?></textarea><br><br>

    <label>Album Image</label><br>
    <input type="file" name="album_image"><br>
    <img src="../<?php echo $row['album_image']; ?>" width="120"><br><br>

    <?php for($i=1;$i<=5;$i++){ ?>
        <label>Album Music <?php echo $i; ?></label><br>
        <input type="file" name="album_music_<?php echo $i; ?>"><br>
        <?php if(!empty($row["album_music_$i"])){ ?>
            <audio controls src="../<?php echo $row["album_music_$i"]; ?>"></audio>
        <?php } ?>
    <?php } ?>
    
    <button type="submit" class="btn btn-primary" name="update_album">Update Album</button>
</form>

      </div>
        </div>

    </div>
</div>

