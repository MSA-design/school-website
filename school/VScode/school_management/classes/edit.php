<?php
include_once "../connect.php";
$conct = new Conect();
$s = $conct->select_one('classes', $_GET['id']);

if (isset($_POST['classes_name'])) {
$conct->update($_POST,'classes',$s['id']);
header('location:\school_management\classes\index.php?edit=success');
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
            <div style="border-radius: 10px;" class="col-6 bg-warning "><h1>page edit Class <?= $s['classes_name'] ?> </h1>
          </div>
            <div class="row justify-content-center m-5 " >
              <div class="col-6 ">
                <form method="post" >
                 <div class="mb-3">
                   <label  class="form-label">Class Name</label>
                  <input type="text" value="<?php print $s['classes_name'] ?>" class="form-control" name="classes_name">
                  <div  class="form-text">add your first name.</div>
                   </div>
                     <div class="mb-3">
                      <label  class="form-label">Capacity</label>
                       <input type="text"  value="<?php print $s['capacity'] ?>" class="form-control" name="capacity">
                   </div>
                   
                    <div class="mb-3">
                      <label  class="form-label">Main Teacher</label>
                       <input type="text" class="form-control" value="<?php print $s['teacher_name'] ?>" name="teacher_name">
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