<?php

include_once "../connect.php";
$connect = new Conect();
if (isset($_POST['id'])) {
    if ($connect->delete("teacher", $_POST['id'])) {
      header('location:\school_management\teacher\index.php?delete=success');
        // print "you delete record";

    }

}
$data = $connect->select("teacher");



include_once "../header.php";
?>

      <div class="row justify-content-center mt-5">
        
        <div class="col-8">
          
          
            <?php
            if (isset($_GET['add']) && $_GET['add'] == "success") {
                print "<div class='alert alert-success'>you add teacher success</div>";

            }
            if (isset($_GET['delete']) && $_GET['delete'] == "success") {
                print "<div class='alert alert-success'>you delete teacher success</div>";

            }
            if (isset($_GET['edit']) && $_GET['edit'] == "success") {
                print "<div class='alert alert-success'>you edit teacher success</div>";

            }

?>
<style>
 /* لون الجدول كله */
 /* لون الجدول */
 table.table {
  background-color: #2c3e50 !important;
  color: #fff !important;
  border-radius: 10px;
 }

 /* رؤوس الجدول (العناوين) */
 table.table thead th {
  background-color: #1a252f !important; /* أغمق شوية */
  color: #fff !important;
  border-radius: 10px;
  }

 /* الخلايا (المحتوى) */
 table.table tbody td {
  background-color: #2c3e50 !important;
  color: #fff !important;
  border-radius: 10px;
  
 }

 /* رقم الصف (#) */
 table.table tbody th {
  background-color: #2c3e50 !important;
  color: #fff !important;
  border-radius: 10px;
 }

 /* تأثير عند المرور بالماوس */
 table.table tbody tr:hover td,
 table.table tbody tr:hover th {
  background-color: #34495e !important;
  
 }

</style>

<?php if(isset($_SESSION['user_name'])){ ?>
        <table  class="table">
            <thead>
              <tr>
                <th scope="col">#</th>
                <th scope="col">First Name</th>
                <th scope="col">Last Name</th>
                <th scope="col">Email</th>
                <th scope="col">Age</th>
                <th scope="col">Add by</th>
                <th scope="col">Delete</th>
                <th scope="col">Edit</th>

              </tr>
            </thead>
            <tbody>
              <?php
          foreach ($data as $key =>
          $value) { ?>
              <tr>
                <th scope="row"><?= $key + 1?></th>
                <td><?=$value['first_name']?></td>
                <td><?=$value['last_name']?></td>
                <td><?=$value['email']?></td>
                <td><?=$value['age']?></td>
                <td><?= @$connect->select_one('users',$value['user_id'])['user_name']?></td>

                <td>
                  <form
                    method="POST"
                    onsubmit="return confirm('Are You Sure Delete teacher')"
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
                  <a class="btn btn-warning" href="\school_management\teacher\edit.php?id=<?= $value ['id'] ?> ">Edit</a>
                </td>
              </tr>
              <?php } ?>
            </tbody>
        </table>

        </div>

      </div>
      <div class="row justify-content-center mt-2">
        <div class="col-2"><a class="btn btn-success" href="\school_management\teacher\add.php">Add new teacher</a></div>
      </div>
      <?php }else{
        header('location:\school_management\users\login.php');
      }?>
      <!-- close -->
   <?php include_once "../footer.php";?>
