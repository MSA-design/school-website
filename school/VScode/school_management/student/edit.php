<?php
include_once "../connect.php";
$conct = new Conect();
$s = $conct->select_one('student_info', $_GET['id']);

if (isset($_POST['first_name'])) {
$conct->update($_POST,'student_info',$s['id']);
header('location:\school_management\student\index.php?edit=success');
}
include_once "../header.php";
?>
<style>
  form {
  background-color: #2c3e50;   
  color: #fff;                 
  padding: 20px;               
  border-radius: 10px;         
 }
 
 عناوين الحقول */


 form .form-control {
  background-color: #34495e; 
  color: #fff;               
  border: 1px solid #fff;    
 }


 form .form-text {
  color: #ddd;
 }

</style>
<?php
if (isset($_SESSION['user_name'])) {?>
        <div class="row justify-content-center m-5">
            <div style="border-radius: 10px;" class="col-6 bg-warning "><h1>page edit student <?= $s['first_name'] ?> </h1>
          </div>
            <div class="row justify-content-center m-5 " >
              <div class="col-6 ">
                <form method="post" >
                 <div class="mb-3">
                   <label  class="form-label">First Name</label>
                  <input type="text" value="<?php print $s['first_name'] ?>" class="form-control" name="first_name">
                  <div  class="form-text">add your first name.</div>
                   </div>
                     <div class="mb-3">
                      <label  class="form-label">Last Name</label>
                       <input type="text"  value="<?php print $s['last_name'] ?>" class="form-control" name="last_name">
                   </div>
                   
                    <div class="mb-3">
                      <label  class="form-label">Email</label>
                       <input type="text" class="form-control" value="<?php print $s['email'] ?>" name="email">
                   </div>
                   
                    <div class="mb-3">
                      <label  class="form-label">Age</label>
                       <input type="number" class="form-control" value="<?php print $s['age'] ?>" name="age">
                   </div>

                  
                  <button type="submit" class="btn btn-warning">Edit</button>
                </form>
            </div>
        </div>
        <?php } else {
            header('location:\school_management\users\login.php');
        }?>
        <!-- close -->
    <?php include_once "../footer.php";?>