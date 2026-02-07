// Dhyan dijiye: Yeh wahi complete code hai jo maine pichle response mein diya tha.
// Ise 'edit_catogory.php' naam se save karein.

<?php
// Database Connection
$conn = mysqli_connect("localhost","root","","batool");
if(!$conn){ die("DB Failed"); }

$msg = "";
$category_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$current_name = '';
$current_desc = '';
$current_image = '';
$form_action = basename($_SERVER['PHP_SELF']); 

// ------------------------------------
// 1. Data Fetching (GET Request - Jab page load hota hai)
// ------------------------------------
if ($category_id > 0) {
    // Categories table se data select karein
    $sql_select = "SELECT * FROM categories WHERE id = $category_id";
    $result_select = mysqli_query($conn, $sql_select);

    if(mysqli_num_rows($result_select) > 0){
        $row = mysqli_fetch_assoc($result_select);
        $current_name = $row['category_name'];
        $current_desc = $row['category_desc'];
        $current_image = $row['category_image'];
    } else {
        $msg = "<div class='alert alert-danger'>Category ID not found.</div>";
        $category_id = 0; 
    }
} else {
    $msg = "<div class='alert alert-warning'>No Category ID provided.</div>";
}

// ------------------------------------
// 2. Data Updating (POST Request - Jab form submit hota hai)
// ------------------------------------
if(isset($_POST['update_category']) && $category_id > 0) {
    
    $update_id = $_POST['id'];
    $new_name = mysqli_real_escape_string($conn, $_POST['category_name']);
    $new_desc = mysqli_real_escape_string($conn, $_POST['category_desc']);
    $old_image = mysqli_real_escape_string($conn, $_POST['old_image']); 
    
    $image_update_query = ""; 
    $final_image_path = $old_image;

    // A. Image Handling (Agar nayi image upload hui ho)
    if(isset($_FILES['category_image']) && $_FILES['category_image']['error'] == 0) {
        $file_name = $_FILES['category_image']['name'];
        $file_tmp = $_FILES['category_image']['tmp_name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        
        $allowed_extensions = array("jpg", "jpeg", "png", "gif");
        
        if(in_array($file_ext, $allowed_extensions)) {
            $unique_name = time() . '_' . rand(1000, 9999) . '.' . $file_ext;
            $upload_dir = "../uploads/categories/";
            
            // Directory check
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $destination = $upload_dir . $unique_name;
            $final_image_path = "uploads/categories/" . $unique_name;

            if(move_uploaded_file($file_tmp, $destination)) {
                // Old file ko delete karein agar maujood ho
                if (!empty($old_image) && file_exists("../" . $old_image) && is_file("../" . $old_image)) {
                    unlink("../" . $old_image);
                }
                $image_update_query = ", category_image = '$final_image_path'";
            } else {
                $msg = "<div class='alert alert-danger'>Error uploading new file. Update failed.</div>";
            }
        } else {
            $msg = "<div class='alert alert-warning'>Only JPG, JPEG, PNG, GIF files are allowed for image update.</div>";
        }
    }
    
    // B. Final Update Query (Only if no critical error occurred)
    if (empty($msg) || strpos($msg, "Error uploading new file") === false) {
        
        $sql_update = "UPDATE categories SET 
            category_name = '$new_name', 
            category_desc = '$new_desc'
            $image_update_query
            WHERE id = $update_id";
        
        if(mysqli_query($conn, $sql_update)) {
            $msg = "<div class='alert alert-success'>Category updated successfully!</div>";
            
            // Current data ko refresh karein
            $current_name = $new_name;
            $current_desc = $new_desc;
            $current_image = $final_image_path;
            
        } else {
            $msg = "<div class='alert alert-danger'>Update failed: " . mysqli_error($conn) . "</div>";
        }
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

<div class="wrapper">
    <div class="main-content">
        <div class="container-fluid">

            <!-- PAGE HEADER -->
            <div class="page-header">
                <div class="page-header-title">
                    <i class="ik ik-music bg-blue"></i>
                    <div class="d-inline">
                        <h5>All Music Files</h5>
                        <span>List of uploaded music</span>
                    </div>
                </div>
            </div>


                <?php if(!empty($msg)) echo $msg; ?>

                <div class="card">
                    <div class="card-header"><h3>Edit Category (ID: <?php echo $category_id; ?>)</h3></div>

                    <div class="card-body">
                        <form method="post" enctype="multipart/form-data" action="<?php echo $form_action; ?>?id=<?php echo $category_id; ?>">
                            
                            <input type="hidden" name="id" value="<?php echo $category_id; ?>">
                            <input type="hidden" name="old_image" value="<?php echo htmlspecialchars($current_image); ?>">

                            <div class="form-group mb-3">
                                <label>Category Name</label>
                                <input type="text" name="category_name" class="form-control" 
                                    value="<?php echo htmlspecialchars($current_name); ?>" required>
                            </div>

                            <div class="form-group mb-3">
                                <label>Category Description</label>
                                <textarea name="category_desc" class="form-control" rows="4"><?php echo htmlspecialchars($current_desc); ?></textarea>
                            </div>

                            <div class="form-group mb-3">
                                <label>Category Image</label>
                                
                                <?php if (!empty($current_image)): ?>
                                    <p>Current Image: <img src="../<?php echo $current_image; ?>" width="100" style="object-fit:cover;"></p>
                                <?php else: ?>
                                    <p>No current image uploaded.</p>
                                <?php endif; ?>
                                
                                <input type="file" name="category_image" accept="image/*" class="form-control-file">
                                <small class="form-text text-muted">Agar aap nayi image upload nahi karna chahte, toh is field ko khali chhod dein.</small>
                            </div>

                            <button type="submit" class="btn btn-primary" name="update_category">Update Category</button>
                            <a href="view_category.php" class="btn btn-secondary">Back to List</a>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>