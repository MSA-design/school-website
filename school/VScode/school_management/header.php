 <?php
 session_start();
?>
<!-- header start -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/school_management/assets/style/bootstrap.min.css" />
    <link rel="stylesheet" href="./mn.css">
    <style>nav a {
  color: #fff !important;
}

body{
    background-color: bisque;

}
nav {
  background-color: #2c3e50 !important; /* لون الخلفية */
  border-radius: 15px;
}
</style>
    <title>School </title>
    

</head>
<body>
<div class="container">


 <nav class="navbar navbar-expand-lg ">
  <div class="container-fluid">
    <a class="navbar-brand" href="http://localhost/school_management/home.php"><?php print isset(($_SESSION['user_name'])) ? $_SESSION['user_name'] :"school_management"  ?></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="/school_management">Home</a>
        </li>
        <?php
       if (isset($_SESSION['user_name'])) { ?>
        <li class="nav-item">
          <a class="nav-link" href="/school_management/student">Student</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/school_management/teacher">Teacher</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/school_management/users">Users</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/school_management/classes">Classes</a>
        <?php } ?>
        
        
        <li style="background-color: #2c3e50 ;" class="nav-item dropdown">
          <a style="background-color: #2c3e50 ;" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Auth
          </a>
          <ul style="background-color: #2c3e50 ;" class="dropdown-menu">
            <?php
           if (!isset($_SESSION['user_name'])) { ?>
            <li><a style="background-color: #2c3e50 ;" class="dropdown-item" href="/school_management/users/login.php">Login</a></li>
            <li><a style="background-color: #2c3e50 ;" class="dropdown-item" href="/school_management/users/add.php">Register</a></li>
            <?php } else {?>
            <li><a style="background-color: #2c3e50 ;" class="dropdown-item" href="/school_management/users/logout.php">logout</a></li>
            <?php } ?>
            
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link disabled" aria-disabled="true">Disabled</a>
        </li>
      </ul>
      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
        <button class="btn btn-secondary" type="submit">Search</button>
      </form>
    </div>
  </div>
 </nav>
<!-- header end -->