<?php 
$data = file_get_contents('data/quran.json');
$menu = json_decode($data, true);

$menu = $menu["menu"];
?>
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/css/bootstrap.min.css" integrity="sha384-GJzZqFGwb1QTTN6wy59ffF1BuGJpLSa9DkKMp0DgiMDm4iYMj70gZWKYbI706tWS" crossorigin="anonymous">

    <title>Surat Al-Qur'an Full</title>
    
  </head>
  <body>
    
  <!-- Navbar -->
  <nav x-data="{ isVisible: true, prevScroll: 0 }" 
       x-init="prevScroll = window.pageYOffset;" 
       @scroll.window="let currScroll = window.pageYOffset; isVisible = currScroll <= prevScroll || currScroll <= 10; prevScroll = currScroll;" 
       :class="isVisible ? 'top-0' : '-top-20'" 
       class="fixed bg-gray-800 text-white w-full transition-all duration-300 z-50">
    <div class="container mx-auto flex justify-between items-center px-4 py-4">
      <h1 class="text-xl font-bold">My Portfolio</h1>
      <ul class="flex space-x-6">
        <li><a href="#about" class="hover:text-gray-400">About</a></li>
        <li><a href="#portfolio" class="hover:text-gray-400">Portfolio</a></li>
        <li><a href="#skills" class="hover:text-gray-400">Skills</a></li>
        <li><a href="#contact" class="hover:text-gray-400">Contact</a></li>
      </ul>
    </div>
  </nav>

    <div class="container">

        <div class="row mt-3">
            <div class="col">
                <h1>All Surat Al-Qur'an</h1><br><br>
            </div>
        </div>

        <div class="row">
            <?php foreach ($menu as $row) : ?>
            <div class="col-md-4">
                <div class="card mb-3">
                    <div class="card-body">
                        <center><img src="img/alquran.jpg" alt="" width="85%" height="85%"></center><br>
                        <h5 class="card-title">Surat : <?= $row["name"]; ?></h5>
                        <h5 class="card-title">Ayat : <?= $row["number_of_ayah"]; ?></h5>
                        <h5 class="card-title">Surat ke : <?= $row["number_of_surah"]; ?></h5>
                        <h5 class="card-title">Diturunkan : <?= $row["place"]; ?></h5>
                        <a class="card-title" href="<?= $row["recitation"]; ?>">Download Audio <?= $row["name"]; ?></a></h5>
                        <h5 class="card-title">Jenis Surat : <?= $row["type"]; ?></h5>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>


    </div>









    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script
    src="https://code.jquery.com/jquery-3.3.1.min.js"
    integrity="sha256-FgpCb/KJQlLNfOu91ta32o/NMZxltwRo8QtmkMRdAu8="
    crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js" integrity="sha384-wHAiFfRlMFy6i5SRaxvfOCifBUQy1xHdJ/yoi7FRNXMRBu5WHdZYu1hA6ZOblgut" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.2.1/js/bootstrap.min.js" integrity="sha384-B0UglyR+jN6CkvvICOB2joaf5I4l3gm9GU6Hc1og6Ls7i6U/mkkaduKaBhlAXv9k" crossorigin="anonymous"></script>
    
  </body>
</html>