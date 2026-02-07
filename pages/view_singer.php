<?php
// Database Connection
$conn = mysqli_connect("localhost","root","","batool");
if(!$conn){ 
    die("DB Failed: Could not connect to database."); 
}
?>


<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="x-ua-compatible" content="ie=edge">
<title>View Singers | Admin Panel</title>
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
                                <a href="add_audio.php" class="menu-item">ADD AUDIO</a>
                                <a href="add_video.php" class="menu-item">ADD VIDEO</a>
                                <a href="add_singer.php" class="menu-item">ADD SINGER</a>
                            </div>
                        </div>

                        <div class="nav-lavel"> all tables</div>
                        <div class="nav-item has-sub">
                            <a href="#"><i class="ik ik-edit"></i><span>ALL TABLES (View)</span></a>
                            <div class="submenu-content">
                                <a href="view_audio.php" class="menu-item">TABLE AUDIO</a>
                                <a href="view_video.php" class="menu-item">TABLE VIDEO </a>
                                <a href="view_singer.php" class="menu-item">TABLE SINGER</a>
                                <a href="view_album.php" class="menu-item">TABLE ALBUM</a>
                                <a href="view_category.php" class="menu-item">TABLE CATEGORY</a>
                            </div>
                        </div>

                        <div class="nav-lavel"> all tables</div>
                        <div class="nav-item has-sub">
                            <a href="#"><i class="ik ik-edit"></i><span>ALL edit and delete </span></a>
                            <div class="submenu-content">
                                <a href="edit_audio.php" class="menu-item">edit AUDIO</a>
                                <a href="edit_video.php" class="menu-item">TABLE VIDEO </a>
                                <a href="view_singer.php" class="menu-item">TABLE SINGER</a>
                                <a href="edit_album.php" class="menu-item">TABLE album</a>
                                <a href="edit_catogory.php" class="menu-item">TABLE category</a>
                            </div>
                        </div>
                        
                        <div class="nav-lavel">REGISTER DATA</div>
                        <div class="nav-item">
                            <a href="registertable.php"><i class="ik ik-credit-card"></i><span>Register User Data</span></a>
                        </div>
                    
                        <div class="nav-lavel">ADD CATOGORIES</div>
                        <div class="nav-item">
                            <a href="add_catogory.php"><i class="ik ik-credit-card"></i><span>ADD CATOGORIES</span></a>
                        </div>

                        <div class="nav-lavel">NEW ALBUM</div>
                        <div class="nav-item">
                            <a href="add_album.php"><i class="ik ik-credit-card"></i><span>NEW ALBUM</span></a>
                        </div>
                        <div class="nav-lavel">REVIEW TABLE</div>
                        <div class="nav-item">
                            <a href="contact_table.php"><i class="ik ik-credit-card"></i><span>REVIEW TABLE</span></a>
                        </div>
                        <div class="nav-lavel">CONTACT TABLE</div>
                        <div class="nav-item">
                            <a href="contact_table.php"><i class="ik ik-credit-card"></i><span>CONTACT TABLE</span></a>
                        </div>
                    </nav>
                </div>
            </div>
        </div><div class="main-content">
        <div class="container-fluid">

            <div class="page-header">
                <div class="page-header-title">
                    <i class="ik ik-users bg-blue"></i> 
                    <div class="d-inline">
                        <h5>All Registered Singers</h5>
                        <span>List of all artists in the database</span>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3>Singers Data Table</h3>
                </div>

                <div class="card-body p-0 table-border-style">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Image</th>
                                    <th>Singer Name</th>
                                    <th>Singer Bio</th> <th>Created At</th>
                                    <th>Edit</th>
                                    <th>Delete</th>
                                </tr>
                            </thead>

                            <tbody>
<?php
$sql = "SELECT * FROM singers ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['singer_name']; ?></td>
            <td><?php echo $row['singer_bio']; ?></td>

            <td>
                <?php if(!empty($row['singer_image'])): ?>
                    <img src="<?php echo $row['singer_image']; ?>" width="80" height="80" style="object-fit:cover; border-radius:5px;">
                <?php else: ?>
                    No Image
                <?php endif; ?>
            </td>

            <td><?php echo $row['created_at']; ?></td>

            <td>
                <a href="edit_singer.php?id=<?php echo $row['id']; ?>">Edit</a><td>
                <td><a href="delete_singer.php?id=<?php echo $row['id']; ?>">Delete</a>
            </td>
        </tr>
<?php
    }
}
?>



                            </tbody>

                        </table>
                    </div>
                </div>

            </div></div></div></div><script src="../plugins/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="../dist/js/theme.min.js"></script>
</body>
</html>