<?php
// Database Connection
$conn = mysqli_connect("localhost","root","","batool");
if(!$conn){ die("DB Failed"); }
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
                    <h5>All Categories</h5>
                    <span>List of uploaded categories</span>
                </div>
            </div>
        </div>

        <!-- TABLE CARD -->
        <div class="card">
            <div class="card-header">
                <h3>Categories</h3>
                <span class="code">All categories added in the database</span>
            </div>

            <div class="card-body p-0 table-border-style">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Thumbnail</th>
                                <th>Category Name</th>
                                <th>Description</th>
                                <th>Created At</th>
                                <th>Edit</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $res = mysqli_query($conn, "SELECT * FROM categories ORDER BY id DESC");
                            if(mysqli_num_rows($res) > 0){
                                while($row = mysqli_fetch_assoc($res)){ ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td>
                                            <?php if(!empty($row['category_image'])){ ?>
                                                <img src="../<?php echo $row['category_image']; ?>" width="70" height="70" style="object-fit:cover;">
                                            <?php } else { echo "No Image"; } ?>
                                        </td>
                                        <td><?php echo $row['category_name']; ?></td>
                                        <td><?php echo substr($row['category_desc'],0,50); ?>...</td>
                                        <td><?php echo $row['created_at']; ?></td>
                                        <td>
                                            <a href="edit_category.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                        </td>
                                        <td>
                                            <a href="delete_category.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this category?');">Delete</a>
                                        </td>
                                    </tr>
                                <?php } 
                            } else { ?>
                                <tr>
                                    <td colspan="7" class="text-center">No categories found.</td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div><!-- card end -->

    </div><!-- container -->
</div><!-- main-content end -->
</div><!-- wrapper -->

<script src="../plugins/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="../dist/js/theme.min.js"></script>
</body>
</html>