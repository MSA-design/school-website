<?php
include_once "../connect.php";
// $host_name="localhost";
// $user_name="root";
// $password="";
// $db="school_mangment";
// $conn=mysqli_connect($host_name,$user_name,$password,$db);



if (isset($_POST['user_name'])) {
    $obg = new Conect();
    if ($obg->insert($_POST, 'users')) {
        header('location:\school_management\users\index.php?add=success');
        exit;
        echo '<div class="alert alert-success">Your operation was successful ✅</div>';
    }


    // // print"<pre>";
    // // var_dump($_POST);
    // // exit;
    // foreach($_POST as $key =>$value){
    //     $values[]="'".$value."'";
    //     $keys[]=$key;
    // }

    // $colmstring=implode(',',$keys);
    // $valuestring=implode(',',$values);
    // if($conn->query("INSERT INTO student_info ($colmstring) VALUES ($valuestring)")){
    //     print"<h1>Yes you add</h1>";
    // }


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

 

        <div class="row justify-content-center">
            <div class="alert alert-success">your success</div>
            <div class="col-6">
              <div class="col-6">
                <form method="post">
                 <div class="mb-3">
                   <label  class="form-label">User Name</label>
                  <input type="text" class="form-control" name="user_name">
                  
                   </div>
                     <div class="mb-3">
                      <label  class="form-label">Email</label>
                       <input type="email" class="form-control" name="email">
                   </div>
                   
                    
                   
                    <div class="mb-3">
                      <label  class="form-label">password</label>
                       <input type="password" class="form-control" name="password">
                   </div>

                  
                  <button type="submit" class="btn btn-warning">Add</button>
                </form>
            </div>
            
            </div>
        </div>
        
  
<?php include_once "../footer.php";?>




