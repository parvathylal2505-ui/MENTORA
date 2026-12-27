<?php
session_start();
include("./parentheader.php");
include("./connection.php");

$parent_id = $_SESSION['user_id'];

// get the student id mapped to this parent
$q = "SELECT student_rollno FROM parentregistration WHERE id='$parent_id'";
$res = mysqli_query($conn, $q) or die("Query Error: " . mysqli_error($conn));
$parent_row = mysqli_fetch_assoc($res);

$student_id = $parent_row['student_rollno'];

// fetch attendance of that student
$check = "SELECT answer.*, s.full_name AS student_name, 
                 s.student_rollno, s.department, v.title AS topic, v.date as exam_date
          FROM answer
          INNER JOIN studentregistration s ON answer.student = s.id
          INNER JOIN exam v ON answer.exam = v.id
          WHERE answer.student = '$student_id'
          ORDER BY answer.date DESC";

$res_check = mysqli_query($conn, $check) or die("Query Error: " . mysqli_error($conn));
?>

<!-- Page Title -->
<div class="page-title dark-background" style="background-image: url(assets/img/education/showcase-1.webp);">
  <div class="container position-relative">
    <h1>View Marks</h1>
    <p>Marks details of your child</p>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="">Home</a></li>
        <li class="current">View Marks</li>
      </ol>
    </nav>
  </div>
</div><!-- End Page Title -->

<div class="container mt-5">
  <h3 class="mb-4">Mark List</h3>
  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Exam</th>
          <th>Marks Obtained</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        if ($res_check && mysqli_num_rows($res_check) > 0) {
            $i = 1;
            while ($row = mysqli_fetch_assoc($res_check)) { ?>
              <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo $row['topic']; ?></td>
                <td><?php echo $row['mark']; ?></td>
              </tr>
        <?php } 
        } else { ?>
          <tr>
            <td colspan="6" class="text-center">No attendance records found.</td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<?php include("commonfooter.php"); ?>
