<?php
session_start();
include("./teacherheader.php");
include("./connection.php"); 

$teacher_id = $_SESSION['user_id'];

// Handle marking completed
if (isset($_GET['eid'])) {
    $id = $_GET['eid'];

    // get attendance records for this exam
    $check = "SELECT answer.*, s.full_name AS student_name, s.department, s.student_rollno 
              FROM answer 
              INNER JOIN studentregistration s ON answer.student = s.id 
              WHERE answer.exam='$id'";

    $res_check = mysqli_query($conn, $check) or die("Query Error: " . mysqli_error($conn));
}
?>

<!-- Page Title -->
<div class="page-title dark-background" style="background-image: url(assets/img/education/showcase-1.webp);">
  <div class="container position-relative">
    <h1>View Submitted Answers</h1>
    <p>Details of students who submitted answers for this exam</p>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="index.php">Home</a></li>
        <li class="current">View Submitted Answers</li>
      </ol>
    </nav>
  </div>
</div><!-- End Page Title -->

<div class="container mt-5">
  <h3 class="mb-4">Answers List</h3>
  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Student Name</th>
          <th>Roll No</th>
          <th>Department</th>
          <th>Date Completed</th>
          <th>Answer</th>
          <th>Mark</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        if ($res_check && mysqli_num_rows($res_check) > 0) {
            $i = 1;
            while ($row = mysqli_fetch_assoc($res_check)) { ?>
              <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo $row['student_name']; ?></td>
                <td><?php echo $row['student_rollno']; ?></td>
                <td><?php echo $row['department']; ?></td>
                <td><?php echo $row['date']; ?></td>
                <td><a href="<?php echo $row['file']; ?>" target="_blank">View Answer</a></td>
                <td>
                    <?php
                    if ($row['mark'] === NULL ) { ?>
                        <form action="" method="POST" >
                        <input type="number" name="mark" value="<?php echo $row['mark']; ?>" min="0" max="100" class="form-control mb-2" style="width: 80px;">
                        <input type="hidden" name="answer_id" value="<?php echo $row['id']; ?>">
                        <button type="submit" name="register" class="btn btn-success btn-sm">Save</button>
                    </form>
                    <?php } else {
                        echo $row['mark'];
                    }
                    ?>
                </td>
              </tr>
        <?php } 
        } else { ?>
          <tr>
            <td colspan="7" class="text-center">No records found.</td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<?php include("commonfooter.php"); ?>


<?php
if (isset($_REQUEST['register'])){
  $mark = $_REQUEST['mark'];
  $answer_id = $_REQUEST['answer_id'];

  $qry2 = "UPDATE `answer` SET `mark` = '$mark' WHERE id = '$answer_id'";
  $insertUser = mysqli_query($conn, $qry2);
  
  if ($insertUser) {
      echo "<script>alert('Mark Saved Successfully');</script>";
      echo "<script>window.location.href='teacherExamSubmissions.php?eid=".$id."';</script>";
      exit();
  } else {
      echo "<script>alert('Failed to Submit Answer')</script>";
  }
}