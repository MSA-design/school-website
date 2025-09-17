<?php

include_once "../connect.php";
$connect = new Conect();
if (isset($_POST['id'])) {
    if ($connect->delete("users", $_POST['id'])) {
        header('location:\school_management\users\index.php?delete=success');
        // print "you delete record";

    }

}
$user_data = $connect->select("users");



include_once "../header.php";
?>
<style>
 /* لون الجدول كله */
 /* لون الجدول */
 table.table {
  background-color: #2c3e50 !important;
  color: #fff !important;
 }

 /* رؤوس الجدول (العناوين) */
 table.table thead th {
  background-color: #1a252f !important; /* أغمق شوية */
  color: #fff !important;
  }

 /* الخلايا (المحتوى) */
 table.table tbody td {
  background-color: #2c3e50 !important;
  color: #fff !important;
 }

 /* رقم الصف (#) */
 table.table tbody th {
  background-color: #2c3e50 !important;
  color: #fff !important;
 }

 /* تأثير عند المرور بالماوس */
 table.table tbody tr:hover td,
 table.table tbody tr:hover th {
  background-color: #34495e !important;
 }

</style>

      <div class="row justify-content-center mt-5">
        
        <div class="col-8">
          
          
            <?php
            if (isset($_GET['add']) && $_GET['add'] == "success") {
                print "<div class='alert alert-success'>you add user success</div>";

            }
            if (isset($_GET['edit']) && $_GET['edit'] == "success") {
                print "<div class='alert alert-success'>you edit user success</div>";

            }
            if (isset($_GET['delete']) && $_GET['delete'] == "success") {
                print "<div class='alert alert-success'>you delete user success</div>";

            }

?>
<?php
if (isset($_SESSION['user_name'])) {?>
       <table class="table">     
            <thead>
              <tr>
                <th scope="col">#</th>
                <th scope="col">User Name</th>
                <th scope="col">Email</th>
                <th scope="col">Delete</th>
                <th scope="col">Edit</th>
              </tr>
            </thead>
            <tbody>
              <?php
          foreach ($user_data as $key =>$value) { ?>
              <tr>
                <th scope="row"><?= $key + 1?></th>
                <td><?=$value['user_name']?></td>
                <td><?=$value['email']?></td>
                
                <td>
                  <form
                    method="POST"
                    onsubmit="return confirm('Are You Sure Delete User')"
                  >
                    <input type="hidden" name="id" value="<?=$value['id']?>" />
                    <input
                      type="submit"
                      class="btn btn-danger"
                      value="Delete"
                    />
                  </form>
                </td>
                <td>
                  <a class="btn btn-warning" href="\school_management\users\edit.php?id=<?= $value ['id'] ?> ">Edit</a>
                </td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
        </div>
      </div>
      <div class="row justify-content-center mt-2">
        <div class="col-2"><a class="btn btn-success" href="\school_management\users\add.php">Add new Users</a></div>
      </div>
      <?php } else {
            header('location:\school_management\users\login.php');
        }?>
      <!-- close -->
   <?php include_once "../footer.php";?>
