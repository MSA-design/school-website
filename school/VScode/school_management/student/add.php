<?php
include_once "../connect.php";




if (isset($_POST['first_name'])) {
    $obg = new Conect();
    if ($obg->insert($_POST, 'student_info')) {
        setcookie("last_student", $_POST['first_name'], time() + (86400 * 7),"/");
        setcookie("last_student_em", $_POST['email'], time() + (86400 * 7),"/");
        setcookie("last_student_date", date("Y-m-d H:i:s"), time() + (86400 * 7), "/");
        header('location:\school_management\student\index.php?add=success');
        exit;
        echo '<div class="alert alert-success">Your operation was successful ✅</div>';
    }



}
include_once "../header.php";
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
<?php
if (isset($_SESSION['user_name'])) {?>
        <div class="row justify-content-center">
            <div class="alert alert-success">your success</div>
            <div class="col-6">
              <div class="col-6">
                <form method="post">
                 <div class="mb-3">
                   <label  class="form-label">First Name</label>
                  <input type="text" class="form-control" name="first_name">
                   
                   </div>
                     <div class="mb-3">
                      <label  class="form-label">Last Name</label>
                       <input type="text" class="form-control" name="last_name">
                   </div>
                   
                    <div class="mb-3">
                      <label  class="form-label">Email</label>
                       <input type="text" class="form-control" name="email">
                   </div>
                   
                    <div class="mb-3">
                      <label  class="form-label">Age</label>
                       <input type="number" class="form-control" name="age">
                   </div>
                   <input type="hidden" name="user_id" value="<?php print $_SESSION['id']?>">

                  
                  <button type="submit"  class="btn btn-primary">Add</button>
                </form>
            </div>
            
            </div>
        </div>
        <?php } else {
            header('location:\school_management\users\login.php');
        }?>
  
<?php include_once "../footer.php";?>




