<?php

include_once "./header.php";

?>


<div class="row justify-content-center">
    <div class="col-6">
        <?php
        if (isset($_SESSION['user_name'])) {
            print"<h1>Welcome ". $_SESSION['user_name']. "</h1>";
        }
?>
        
 </div>
  <div style="border-radius: 20px;" >
        <div id="carouselExampleFade" class="carousel slide carousel-fade">
     <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="./assets/image/IMG-20250910-WA0004_refined.png" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="./assets/image/istockphoto-1410950079-612x612.jpg" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="./assets/image/high-school-building-26880366.webp" class="d-block w-100" alt="...">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
 </div>
 </div>

 
</div>
<div class="row justify-content-center m-5">
  <div class="d-flex gap-3">
  <div class="card" style="width: 18rem; background-color: #2c3e50;">
    <img src="./assets/image/IMG-20250910-WA0001_refined.png" class="card-img-top" alt="...">
    <div class="card-body">
      <h5 class="card-title" style="color:#fff;">Student</h5>
      <p class="card-text" style="color:#fff;">Some quick example text to build on the card title.</p>
      <a href="./student/index.php" class="btn btn-warning">Students</a>
    </div>
  </div>

  <div class="card" style="width: 18rem;  background-color: #2c3e50;">
    <img src="./assets/image/IMG-20250910-WA0002_refined.png" class="card-img-top" alt="...">
    <div class="card-body">
      <h5 class="card-title" style="color:#fff;">Users</h5>
      <p class="card-text " style="color:#fff;">Some quick example text to build on the card title.</p>
      <a href="./users/index.php" class="btn btn-warning"  >Users</a>
    </div>
  </div>

  <div class="card" style="width: 18rem;  background-color: #2c3e50;">
    <img src="./assets/image/istockphoto-1410336912-612x612.jpg" class="card-img-top" alt="...">
    <div class="card-body">
      <h5 class="card-title" style="color:#fff;">teacher</h5>
      <p class="card-text " style="color:#fff;">Some quick example text to build on the card title.</p>
      <a href="./teacher/index.php" class="btn btn-warning"  >Teachers</a>
    </div>
  </div>
  <div class="card" style="width: 18rem;  background-color: #2c3e50;">
    <img src="./assets/image/IMG-20250910-WA0003_refined.png" class="card-img-top" alt="...">
    <div class="card-body">
      <h5 class="card-title" style="color:#fff;">Classes</h5>
      <p class="card-text " style="color:#fff;">Some quick example text to build on the card title.</p>
      <a href="./classes/index.php" class="btn btn-warning"  >Classes</a>
    </div>
  </div>
</div>



<div class="container">
  <div class="row justify-content-center mt-5 mb-5">
  <div class="col-6" style="border-radius:20px;">
    <div class="card text-center style" style="background-color:bisque; border-radius:10px;">
  <div class="card-header" style="color:aliceblue ;background-color: #2c3e50; border-radius:10px;">
    Last Student added
  </div>
  <div class="card-body ">
    <h5 class="card-title " ><?php print isset($_COOKIE['last_student'])? $_COOKIE['last_student'] : "";?></h5>
    <p class="card-text"><?php print isset($_COOKIE['last_student_em'])? ($_COOKIE['last_student_em']) : "eee";?></p>
    <a href="./student/add.php" class="btn btn-primary " style="background-color: #2c3e50;">Add new student</a>
    <p class="card-text">
    Added on: <?php echo date("Y-m-d H:i:s", strtotime($_COOKIE['last_student_date'])); ?>
</p>

  </div>
  </div>
</div></div>
</div>

<?php
include_once "./footer.php";
?>