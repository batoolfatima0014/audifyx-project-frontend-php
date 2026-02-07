<?php

// Database connection
$conn = mysqli_connect("localhost","root","","batool");
if(!$conn){
    die("Connection Failed");
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $title = $_POST['music_title'];

    // Image upload (save in same folder)
    $imageName = "";
    if(!empty($_FILES['music_thumbnail']['name'])){
        $imageName = time() . "_" . $_FILES['music_thumbnail']['name'];
        move_uploaded_file($_FILES['music_thumbnail']['tmp_name'], $imageName);
    }

    // Insert into database
    $sql = "INSERT INTO abc (title, image_name)
            VALUES ('$title', '$imageName')";

    if(mysqli_query($conn, $sql)){
        echo "Image inserted successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}


$conn = mysqli_connect("localhost","root","","batool");

$sql = "SELECT * FROM abc";
$res = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   <form method="POST" enctype="multipart/form-data">
    <input type="text" name="music_title" placeholder="Title"><br><br>
    <input type="file" name="music_thumbnail" accept="image/*"><br><br>
    <button type="submit">Upload</button>
</form>
 

<h2>Show Uploaded Images</h2>

<?php while($row = mysqli_fetch_assoc($res)) { ?>

    <div style="margin-bottom:20px;">
        <h3><?php echo $row['title']; ?></h3>
        <img src="<?php echo $row['image_name']; ?>" width="300">
    </div>

<?php } ?>
</body>
</html>   



<div class="col-12 col-sm-6 col-md-4 col-lg-2">
                <div class="single-album-area wow fadeInUp" data-wow-delay="200ms">
                    <div class="album-thumb">
                        <img src="img/bg-img/b6.jpg" alt="">
                    </div>
                    <div class="album-info">
                        <a href="pages/b6.php">
                            <h5>Hip-Hop</h5>
                        </a>
                        <p>Buble Gum</p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                <div class="single-album-area wow fadeInUp" data-wow-delay="300ms">
                    <div class="album-thumb">
                        <img src="img/bg-img/b1.jpg" alt="">
                    </div>
                    <div class="album-info">
                        <a href="pages/b1.php">
                            <h5>Acoustic</h5>
                        </a>
                        <p>Radio Station</p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                <div class="single-album-area wow fadeInUp" data-wow-delay="400ms">
                    <div class="album-thumb">
                        <img src="img/bg-img/b2.jpg" alt="">
                    </div>
                    <div class="album-info">
                        <a href="pages/b2.php">
                            <h5>Lo-fi</h5>
                        </a>
                        <p>Buble Gum</p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                <div class="single-album-area wow fadeInUp" data-wow-delay="500ms">
                    <div class="album-thumb">
                        <img src="img/bg-img/b3.jpg" alt="">
                    </div>
                    <div class="album-info">
                        <a href="pages/b3.php">
                            <h5>Pop</h5>
                        </a>
                        <p>The Album</p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-md-4 col-lg-2">
                <div class="single-album-area wow fadeInUp" data-wow-delay="600ms">
                    <div class="album-thumb">
                        <img src="img/bg-img/b4.jpg" alt="">
                    </div>
                    <div class="album-info">
                        <a href="pages/b4.php">
                            <h5>Edm</h5>
                        </a>
                        <p>Buble Gum</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>