<?php
session_start();
include("./teacherheader.php");
include("./connection.php");

$teacher_id = $_SESSION['user_id'];

// Handle marking completed
if (isset($_GET['vid'])) {
    $id = $_GET['vid'];

    // get attendance records for this video
    $check = "SELECT v_attendence.*, s.full_name AS student_name, s.department, s.student_rollno 
              FROM v_attendence 
              INNER JOIN studentregistration s ON v_attendence.student_id = s.id 
              WHERE v_attendence.vedio_id='$id'";

    $res_check = mysqli_query($conn, $check) or die("Query Error: " . mysqli_error($conn));
}
?>

<!-- Page Title -->
<div class="page-title dark-background" style="background-image: url(assets/img/education/showcase-1.webp);">
  <div class="container position-relative">
    <h1>View Attendance</h1>
    <p>Attendance details of students who completed this video</p>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="index.php">Home</a></li>
        <li class="current">View Attendance</li>
      </ol>
    </nav>
  </div>
</div><!-- End Page Title -->

<div class="container mt-5">
  <h3 class="mb-4">Attendance List</h3>
  <div class="table-responsive">
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Student Name</th>
          <th>Roll No</th>
          <th>Department</th>
          <th>Date Completed</th>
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
              </tr>
        <?php } 
        } else { ?>
          <tr>
            <td colspan="5" class="text-center">No attendance records found.</td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<?php include("commonfooter.php"); ?>
