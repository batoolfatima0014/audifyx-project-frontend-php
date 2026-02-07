<?php
// Database Connection
$conn = mysqli_connect("localhost","root","","batool");
if(!$conn){ die("DB Failed"); }

// 1. Data Fetching (Current singer data)
$singer_id = 0;
$row = []; // Initialize $row to prevent warnings if ID is missing
$message = '';
$current_image = '';
$current_bio = '';
$current_name = '';

if(isset($_GET['id'])){
    $singer_id = $_GET['id'];
    $sql_select = "SELECT * FROM singers WHERE id = $singer_id";
    $result_select = mysqli_query($conn, $sql_select);

    if(mysqli_num_rows($result_select) > 0){
        $row = mysqli_fetch_assoc($result_select);
        $current_name = $row['singer_name'];
        $current_bio = $row['singer_bio']; // *** FIX: 'singer_details' se 'singer_bio' kiya ***
        $current_image = $row['singer_image'];
    } else {
        $message = "<div class='alert alert-danger'>Singer not found.</div>";
    }
} else {
    $message = "<div class='alert alert-warning'>No Singer ID provided.</div>";
}

// 2. Data Update (Form Submission Logic)
if(isset($_POST['update_singer'])){
    $id = $_POST['id'];
    $singer_name = mysqli_real_escape_string($conn, $_POST['singer_name']);
    $singer_bio = mysqli_real_escape_string($conn, $_POST['singer_bio']); // *** FIX: 'singer_details' se 'singer_bio' kiya ***
    
    // Default update query (assuming image is not changed)
    $sql_update = "UPDATE singers SET 
        singer_name = '$singer_name', 
        singer_bio = '$singer_bio' 
        WHERE id = $id";
    
    $run_update = mysqli_query($conn, $sql_update);
    
    if($run_update){
        $message = "<div class='alert alert-success'>Profile updated successfully!</div>";
        // Optionally, redirect to the view page
        // header("Location: view_singer.php"); exit();
    } else {
        $message = "<div class='alert alert-danger'>Update failed: ".mysqli_error($conn)."</div>";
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
            <?php echo $message; ?>

            <div class="card">
                <div class="card-body">
                    <form action="edit_singer.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?php echo $singer_id; ?>">

                        <div class="form-group">
                            <label for="singer_name">Singer Name</label>
                            <input type="text" id="singer_name" class="form-control" name="singer_name" 
                                value="<?php echo htmlspecialchars($current_name); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="singer_bio">Singer Details / Biography</label>
                            <textarea id="singer_bio" class="form-control" name="singer_bio" rows="4">
                                <?php echo htmlspecialchars($current_bio); ?>
                            </textarea>
                        </div>

                        <div class="form-group">
                            <label for="singer_image">Singer Image (Thumbnail)</label>
                            
                            <?php if ($current_image): ?>
                                <p>Current Image: <img src="../<?php echo $current_image; ?>" width="100"></p>
                            <?php else: ?>
                                <p>No current image uploaded. (Or file not found on server.)</p>
                            <?php endif; ?>
                            
                            <input type="file" id="singer_image" class="form-control" name="singer_image">
                            <small class="form-text text-muted">Agar aap nayi image upload nahi karna chahte, toh is field ko khali chhod dein.</small>
                        </div>

                        <button type="submit" name="update_singer" class="btn btn-primary">Update Singer Profile</button>
                        <a href="view_singer.php" class="btn btn-secondary">Back to List</a>
                    </form>
                </div>
            </div>

        </div></div></div></body>
</html>