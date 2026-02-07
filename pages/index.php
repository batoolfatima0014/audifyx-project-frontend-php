
<?php
$conn = mysqli_connect("localhost","root","","batool");

$sql = "SELECT * FROM music_audio";
$res = mysqli_query($conn, $sql);
?>

<?php
// Singer connection
$conn_singer = mysqli_connect("localhost","root","","batool");
if(!$conn_singer){ die("DB Failed"); }

$sql_singer = "SELECT * FROM singers";
$res_singer = mysqli_query($conn_singer, $sql_singer);
?>


<!DOCTYPE html>
<html lang="en"> 

<head>
    <head>
  ...
  <style>
    .album-card{
        display:inline-block;
        width:180px;
        margin:10px;
        text-align:center;
    }
    .album-card img.album-cover{
        width:100%;
        height:180px;
        object-fit:cover;
        border-radius:8px;
    }
    .album-info h5{
        margin:6px 0 2px;
        font-size:16px;
        color:#fff;
    }
    .album-info p{
        margin:0;
        font-size:14px;
        color:#b3b3b3;
    }
  </style>
</head>

    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- The above 4 meta tags *must* come first in the head; any other head content must come *after* these tags -->

    <!-- Title -->
    <title>Audifyx – The Future of Music</title>

    

    <!-- Favicon -->
    <link rel="icon" href="img/core-img/Faviconx.ico">

    <!-- Stylesheet -->
    <link rel="stylesheet" href="style.css">

</head>

<body>
    <!-- Preloader -->
    <div class="preloader d-flex align-items-center justify-content-center">
        <div class="lds-ellipsis">
            <div></div>
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>

    <!-- ##### Header Area Start ##### -->
    <header class="header-area">
        <!-- Navbar Area -->
        <div class="oneMusic-main-menu">
            <div class="classy-nav-container breakpoint-off">
                <div class="container">
                    <!-- Menu -->
                    <nav class="classy-navbar justify-content-between" id="oneMusicNav">

                        <!-- Nav brand -->
                        <a href="index.php" class="nav-brand"><img src="img/core-img/Logo.png" alt=""></a>

                        <!-- Navbar Toggler -->
                        <div class="classy-navbar-toggler">
                            <span class="navbarToggler"><span></span><span></span><span></span></span>
                        </div>

                        <!-- Menu -->
                        <div class="classy-menu">

                            <!-- Close Button -->
                            <div class="classycloseIcon">
                                <div class="cross-wrap"><span class="top"></span><span class="bottom"></span></div>
                            </div>
  <!-- Search Bar -->
                     <div class="search-container">
                      <input type="text" id="liveSearch" placeholder="Search music, artists, albums..." onkeyup="searchNow()">
                        <i class="fa fa-search search-icon"></i>
                    <div id="searchResults"></div>
                    </div>
                            <!-- Nav Start -->
                            <div class="classynav">
                                <ul>
                                    <li><a href="index.php">Home</a></li>
                                    <li><a href="pages/albums-store.php">Albums</a></li>
                                    <li><a href="pages/event.php">Events</a></li>
                                    <li><a href="pages/contact.php">Contact</a></li>
                                    <li><a href="pages/review_rating.php">review</a></li>
                                </ul>

                                <!-- Login/Register & Cart Button -->
                                <div class="login-register-cart-button d-flex align-items-center">
                                    <!-- Login/Register -->
                                    <div class="login-register-btn mr-50">
                                        <a href="pages/register.php" id="loginBtn">Login / Register</a>
                                    </div>
                                </div>
                            </div>
                            <!-- Nav End -->

                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <!-- ##### Header Area End ##### -->

    <!-- ##### Header Area End ##### -->

    <!-- ##### Hero Area Start ##### -->
   <!-- ##### Hero Area Start ##### -->
    <section class="hero-area">
        <div class="hero-slides owl-carousel">
            <!-- Single Hero Slide -->
            <div class="single-hero-slide d-flex align-items-center justify-content-center">
                <!-- Slide Img -->
                <div class="slide-img bg-img" style="background-image: url(img/bg-img/bg-1.jpg);"></div>
                <!-- Slide Content -->
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="hero-slides-content text-center">
                                <h6 data-animation="fadeInUp" data-delay="100ms">Latest album</h6>
                                <h2 data-animation="fadeInUp" data-delay="300ms">Audifyx <span>Audifyx</span></h2>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Single Hero Slide -->
            <div class="single-hero-slide d-flex align-items-center justify-content-center">
                <!-- Slide Img -->
                <div class="slide-img bg-img" style="background-image: url(img/bg-img/bg-2.jpg);"></div>
                <!-- Slide Content -->
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="hero-slides-content text-center">
                                <h6 data-animation="fadeInUp" data-delay="100ms">Latest album</h6>
                                <h2 data-animation="fadeInUp" data-delay="300ms">The Future of Music <span>The Future of Music</span></h2>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ##### Hero Area End ##### -->
    <!-- ##### Latest Albums Area Start ##### -->
<section class="latest-albums-area section-padding-100">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-heading style-2">
                    <p>See what’s new</p>
                    <h2>Latest Albums</h2>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-12 col-lg-9">
                <div class="ablums-text text-center mb-70">
                    <p></p>
                </div>
            </div>
        </div>

   <div class="row">
                <div class="col-12">
                    <div class="albums-slideshow owl-carousel">
                        <!-- Single Album -->
                        <div class="single-album">
                            <img src="img/bg-img/a1.jpg" alt="">
                            <div class="album-info">
                                <a href="pages/a1.php">
                                    <h5>Misfit</h5>
                                </a>
                                <p>Talwinder</p>
                            </div>
                        </div>

                        <!-- Single Album -->
                        <div class="single-album">
                            <img src="img/bg-img/a2.jpg" alt="">
                            <div class="album-info">
                                <a href="pages/a2.php">
                                    <h5>Dil Kay Parday</h5>
                                </a>
                                <p>Hassan Raheem</p>
                            </div>
                        </div>

                        <!-- Single Album -->
                        <div class="single-album">
                            <img src="img/bg-img/a3.jpg" alt="">
                            <div class="album-info">
                                <a href="pages/a3.php">
                                    <h5>Superstar</h5>
                                </a>
                                <p>Bilal Saeed</p>
                            </div>
                        </div>

                        <!-- Single Album -->
                        <div class="single-album">
                            <img src="img/bg-img/a4.jpg" alt="">
                            <div class="album-info">
                                <a href="pages/a4.php">
                                    <h5>Afro Freak</h5>
                                </a>
                                <p>Akon</p>
                            </div>
                        </div>

                        <!-- Single Album -->
                        <div class="single-album">
                            <img src="img/bg-img/a5.jpg" alt="">
                            <div class="album-info">
                                <a href="pages/a5.php">
                                    <h5>Lost Found</h5>
                                </a>
                                <p>Faheem Abdullah</p>
                            </div>
                        </div>

                        <!-- Single Album -->
                        <div class="single-album">
                            <img src="img/bg-img/a6.jpg" alt="">
                            <div class="album-info">
                                <a href="pages/a6.php">
                                    <h5>Daaman</h5>
                                </a>
                                <p>Kaifi Khalil</p>
                            </div>
                        </div>

                        <!-- Single Album -->
                        <div class="single-album">
                            <img src="img/bg-img/a7.jpg" alt="">
                            <div class="album-info">
                                <a href="pages/a7.php">
                                    <h5>Rebirth</h5>
                                </a>
                                <p>Young Stunners</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</section>


                </div>
            </div>
        </div>

    </div>
</section>

    <!-- ##### Latest Albums Area End ##### -->

<?php
$conn = mysqli_connect("localhost","root","","batool");
if(!$conn){ die("Database connection failed: " . mysqli_connect_error()); }

$res_video = mysqli_query($conn, "SELECT * FROM music_video ORDER BY id DESC");
?>

<section class="oneMusic-buy-now-area has-fluid bg-gray section-padding-100">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-4">
                <div class="section-heading style-2">
                    <h2>See What’s New</h2>
                </div>
            </div>
        </div>

        <div class="row">
           <?php while($row = mysqli_fetch_assoc($res_video)) { ?>
<div class="col-12 col-sm-6 col-md-4 col-lg-2">
    <div class="single-album-area wow fadeInUp" data-wow-delay="100ms">

        <div class="album-thumb">
            <img src="<?php echo $row['music_thumbnail']; ?>" alt="">
            <div class="play-icon">
                <a href="<?php echo $row['music_file']; ?>" class="video--play--btn">
                    <span class="icon-play-button"></span>
                </a>
            </div>
        </div>

       <div class="album-info">
    <a href="#">
        <h5 style="font-weight: bold; color: #000; margin: 0;">
            <?php echo $row['music_title']; ?>
        </h5>
    </a>
    <p>
        <?php echo $row['music_intro']; ?>
    </p>
</div>


    </div>
</div>
<?php } ?>

        </div>
    </div>
</section>




         
                <!-- ##### Categories Area Start ##### -->
<?php
// ---- DB Connection ----
$conn = mysqli_connect("localhost","root","","batool");
if(!$conn){ die("Database connection failed: " . mysqli_connect_error()); }

// ---- Fetch Categories ----
$res_cat = mysqli_query($conn, "SELECT * FROM categories ORDER BY id DESC");
?>

<!-- ##### Categories Area Start ##### -->
<section class="categories-area section-padding-100">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-4">
                <div class="section-heading style-2">
                    <h2>Categories</h2>
                </div>
            </div>
        </div>

        <div class="row">
            <?php while($cat = mysqli_fetch_assoc($res_cat)) { 
                // Check image exists else use default
                $imgPath = (!empty($cat['category_image']) && file_exists('uploads/categories/'.$cat['category_image'])) 
                           ? 'uploads/categories/'.$cat['category_image'] 
                           : 'uploads/default-category.png';
            ?>
            <div class="col-12 col-sm-6 col-md-4 col-lg-2 mb-4">
                <div class="single-album-area wow fadeInUp" data-wow-delay="100ms">
                    <div class="album-thumb">
                        <img src="<?php echo $imgPath; ?>" 
                             alt="<?php echo $cat['category_name']; ?>" 
                             style="width:100%; height:150px; object-fit:cover; border-radius:5px;">
                    </div>
                  <div class="album-info text-center mt-2">
<h5 style="font-weight: bold; color: #000;">
    <a href="pages/b1.php?id=<?php echo $cat['id']; ?>" 
       style="color: #000; text-decoration: none;">
        <?php echo $cat['category_name']; ?>
    </a>
</h5>

    <p>
        <?php echo substr($cat['category_desc'],0,50); ?>...
    </p>

</div>

                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>



            
<!-- ##### Categories Area End ##### -->


    <!-- ##### Featured Artist Area Start ##### -->
    <section class="featured-artist-area section-padding-100 bg-img bg-overlay bg-fixed" style="background-image: url(img/bg-img/bg-4.jpg);">
        <div class="container">
            <div class="row align-items-end">
                <div class="col-12 col-md-5 col-lg-4">
                    <div class="featured-artist-thumb">
                        <img src="img/bg-img/fa.jpg" alt="">
                    </div>
                </div>
                <div class="col-12 col-md-7 col-lg-8">
                    <div class="featured-artist-content">
                        <!-- Section Heading -->
                        <div class="section-heading white text-left mb-30">
                            <p>See what’s new</p>
                            <h2>ATIF ASLAM</h2>
                        </div>
                        <p>Atif Aslam's story is one of humble beginnings in Pakistan, a passion for music, a breakthrough with the band Jal and hit song "Aadat," a massive solo career in Bollywood and beyond, marked by soulful hits, and a recent focus on spirituality and reconnecting with his roots, despite personal losses and career shifts.</p>
                        <div class="song-play-area">
                            <div class="song-name">
                                <p>01. Main Hit Song</p>
                            </div>
                            <audio preload="auto" controls>
                                <source src="audio/dummy-audio.mp3">
                            </audio>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
   
    <!-- ##### Featured Artist Area Start ##### -->
    <section class="featured-artist-area section-padding-100 bg-img bg-overlay bg-fixed" style="background-image: url(img/bg-img/bg-4.jpg);">
        <div class="container">
            <div class="row align-items-end">
                <div class="col-12 col-md-5 col-lg-4">
                    <div class="featured-artist-thumb">
                        <img src="img/bg-img/fa.jpg" alt="">
                    </div>
                </div>
                <div class="col-12 col-md-7 col-lg-8">
                    <div class="featured-artist-content">
                        <!-- Section Heading -->
                        <div class="section-heading white text-left mb-30">
                            <p>See what’s new</p>
                            <h2>Buy What’s New</h2>
                        </div>
                        <p>Nam tristique ex vel magna tincidunt, ut porta nisl finibus. Vivamus eu dolor eu quam varius rutrum. Fusce nec justo id sem aliquam fringilla nec non lacus. Suspendisse eget lobortis nisi, ac cursus odio. Vivamus nibh velit, rutrum at ipsum ac, dignissim iaculis ante. Donec in velit non elit pulvinar pellentesque et non eros.</p>
                        <div class="song-play-area">
                            <div class="song-name">
                                <p>01. Main Hit Song</p>
                            </div>
                            <audio preload="auto" controls>
                                <source src="audio/dummy-audio.mp3">
                            </audio>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ##### Featured Artist Area End ##### -->

    <!-- ##### Miscellaneous Area Start ##### -->
    <section class="miscellaneous-area section-padding-100-0">
        <div class="container">
            <div class="row">
                <!-- ***** Weeks Top ***** -->
                <div class="col-12 col-lg-4">
                    <div class="weeks-top-area mb-100">
                        <div class="section-heading text-left mb-50 wow fadeInUp" data-wow-delay="50ms">
                            <p>See what’s new</p>
                            <h2>This week’s top</h2>
                        </div>

                        <!-- Single Top Item -->
                        <div class="single-top-item d-flex wow fadeInUp" data-wow-delay="100ms">
                            <div class="thumbnail">
                                <img src="img/bg-img/wt1.jpg" alt="">
                            </div>
                            <div class="content-">
                                <h6>Sam Smith</h6>
                                <p>Underground</p>
                            </div>
                        </div>

                        <!-- Single Top Item -->
                        <div class="single-top-item d-flex wow fadeInUp" data-wow-delay="150ms">
                            <div class="thumbnail">
                                <img src="img/bg-img/wt2.jpg" alt="">
                            </div>
                            <div class="content-">
                                <h6>Power Play</h6>
                                <p>In my mind</p>
                            </div>
                        </div>

                        <!-- Single Top Item -->
                        <div class="single-top-item d-flex wow fadeInUp" data-wow-delay="200ms">
                            <div class="thumbnail">
                                <img src="img/bg-img/wt3.jpg" alt="">
                            </div>
                            <div class="content-">
                                <h6>Cristinne Smith</h6>
                                <p>My Music</p>
                            </div>
                        </div>

                        <!-- Single Top Item -->
                        <div class="single-top-item d-flex wow fadeInUp" data-wow-delay="250ms">
                            <div class="thumbnail">
                                <img src="img/bg-img/wt4.jpg" alt="">
                            </div>
                            <div class="content-">
                                <h6>The Music Band</h6>
                                <p>Underground</p>
                            </div>
                        </div>

                        <!-- Single Top Item -->
                        <div class="single-top-item d-flex wow fadeInUp" data-wow-delay="300ms">
                            <div class="thumbnail">
                                <img src="img/bg-img/wt5.jpg" alt="">
                            </div>
                            <div class="content-">
                                <h6>Creative Lyrics</h6>
                                <p>Songs and stuff</p>
                            </div>
                        </div>

                        <!-- Single Top Item -->
                        <div class="single-top-item d-flex wow fadeInUp" data-wow-delay="350ms">
                            <div class="thumbnail">
                                <img src="img/bg-img/wt6.jpg" alt="">
                            </div>
                            <div class="content-">
                                <h6>The Culture</h6>
                                <p>Pop Songs</p>
                            </div>
                        </div>

                    </div>
                </div>

 <!-- ***** New Hits Songs ***** -->
<div class="col-12 col-lg-4">
    <div class="new-hits-area mb-100">
        
        <div class="section-heading text-left mb-50 wow fadeInUp" data-wow-delay="50ms">
            <p>See what’s new</p>
            <h2>New Hits</h2>
        </div>

        <?php while($row = mysqli_fetch_assoc($res)) { ?>
        <div class="single-new-item d-flex align-items-center justify-content-between wow fadeInUp mb-20"
             data-wow-delay="100ms" 
             style="padding: 12px; border: 1px solid #eee; border-radius: 10px; background: #fafafa;">

            <!-- Left Side -->
            <div class="first-part d-flex align-items-center" style="gap: 15px;">

                
            <!-- Thumbnail -->
                <div class="thumbnail">
                   <img src="<?php echo $row['music_thumbnail']; ?>" width="300">



                </div>

                <!-- Content -->
                <div class="content-" style="display: flex; flex-direction: column;">
                    <h6 style="margin: 0; font-weight: 600;"><?php echo $row['music_title']; ?></h6>
                    <p style="margin: 5px 0 0; font-size: 14px; color: #666;">
                        <?php echo $row['music_intro']; ?>
                    </p>
                </div>

            </div>

            <!-- Audio -->
            <audio preload="auto" controls style="width: 160px;">
                <source src="<?php echo $row['music_file']; ?>" type="audio/mpeg">
            </audio>

        </div>
        <?php } ?>

    </div>
</div>



                <!-- ***** Popular Artists ***** -->
                <div class="col-12 col-lg-4">
                    <div class="popular-artists-area mb-100">
                        <div class="section-heading text-left mb-50 wow fadeInUp" data-wow-delay="50ms">
                            <p>See what’s new</p>
                            <h2>Popular Artist</h2>
                        </div>

                      
       <?php while($s = mysqli_fetch_assoc($res_singer)) { ?>
<div class="single-artists d-flex align-items-center wow fadeInUp" data-wow-delay="100ms">
    <div class="thumbnail">
        <img src="<?php echo $s['singer_image']; ?>" alt="">
    </div>
    <div class="content-">
        <p><?php echo $s['singer_name']; ?></p>
    </div>
</div>
<?php } ?>


                       
            </div>
        </div>
    </section>
    <!-- ##### Miscellaneous Area End ##### -->

    <!-- ##### Contact Area Start ##### -->
    <section class="contact-area section-padding-100 bg-img bg-overlay bg-fixed has-bg-img" style="background-image: url(img/bg-img/bg-2.jpg);">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="section-heading white wow fadeInUp" data-wow-delay="100ms">
                        <p>See what’s new</p>
                        <h2>Get In Touch</h2>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <!-- Contact Form Area -->
                    <div class="contact-form-area">
                        <form action="#" method="post">
                            <div class="row">
                                <div class="col-md-6 col-lg-4">
                                    <div class="form-group wow fadeInUp" data-wow-delay="100ms">
                                        <input type="text" class="form-control" id="name" placeholder="Name">
                                    </div>
                                </div>
                                <div class="col-md-6 col-lg-4">
                                    <div class="form-group wow fadeInUp" data-wow-delay="200ms">
                                        <input type="email" class="form-control" id="email" placeholder="E-mail">
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="form-group wow fadeInUp" data-wow-delay="300ms">
                                        <input type="text" class="form-control" id="subject" placeholder="Subject">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group wow fadeInUp" data-wow-delay="400ms">
                                        <textarea name="message" class="form-control" id="message" cols="30" rows="10" placeholder="Message"></textarea>
                                    </div>
                                </div>
                                <div class="col-12 text-center wow fadeInUp" data-wow-delay="500ms">
                                    <button class="btn oneMusic-btn mt-30" type="submit">Send <i class="fa fa-angle-double-right"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ##### Contact Area End ##### -->

    <!-- ##### Footer Area Start ##### -->
    <footer class="footer-area">
        <div class="container">
            <div class="row d-flex flex-wrap align-items-center">
                <div class="col-12 col-md-6">
                    <a href="#"><img src="img/core-img/logo.png" alt=""></a>
                    <p class="copywrite-text"><a href="#"><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved | This template is made with <i class="fa fa-heart-o" aria-hidden="true"></i> by <a href="https://colorlib.com" target="_blank">Colorlib</a>
<!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. --></p>
                </div>

                <div class="col-12 col-md-6">
                    <div class="footer-nav">
                        <ul>
                            <li><a href="#">Home</a></li>
                            <li><a href="#">Albums</a></li>
                            <li><a href="#">Events</a></li>
                            <li><a href="#">News</a></li>
                            <li><a href="#">Contact</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- ##### Footer Area Start ##### -->

    <!-- ##### All Javascript Script ##### -->
    <!-- jQuery-2.2.4 js -->
    <script src="js/jquery/jquery-2.2.4.min.js"></script>
    <!-- Popper js -->
    <script src="js/bootstrap/popper.min.js"></script>
    <!-- Bootstrap js -->
    <script src="js/bootstrap/bootstrap.min.js"></script>
    <!-- All Plugins js -->
    <script src="js/plugins/plugins.js"></script>
    <!-- Active js -->
    <script src="js/active.js"></script>
</body>

</html>