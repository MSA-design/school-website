<?php

include_once "../header.php";
include_once "../connect.php";
$conect = new Conect();
if (isset($_POST['user_name'])) {
    $user = $conect->login($_POST['user_name'], $_POST['password']);
    if (count($user) > 0) {
        $_SESSION['user_name']=$user['user_name'];
        $_SESSION['id']=$user['id'];
        header('location:\school_management\home.php');
        exit();
    } else {
        print"user not login";
    }
}
?>

<style>
  form {
  background-color: #2c3e50;   /* لون الخلفية */
  color: #fff;                 /* النص أبيض */
  padding: 20px;               /* مسافة داخلية */
  border-radius: 10px;         /* حواف مدورة */
 }

 عناوين الحقول */
 /* form label {
  color: #fff; /* النص أبيض */


 /* الحقول (input) */
 form .form-control {
  background-color: #34495e; /* أغمق شوية من الخلفية */
  color: #fff;               /* النص أبيض */
  border: 1px solid #fff;    /* حدود بيضاء */
 }

 /* نص المساعدة */
 form .form-text {
  color: #ddd; /* رمادي فاتح */
 }

</style>
<div class="row justify-content-center m-5">
    <div class="col-6">
        <form action="" method="POST">
            <div class="m-3">
                <label class="form_lable">User Name</label>
                <input type="text" class="form-control" name="user_name" >
            </div>
            <div class="m-3">
                <label class="form_lable">password</label>
                <input type="password" class="form-control" name="password" >
            </div>
            <div class="m-3">
                <button type="submit" class="btn btn-warning">Login</button>
            </div>
            
        </form>
    </div>
</div>

<?php
include_once "../footer.php"
?>