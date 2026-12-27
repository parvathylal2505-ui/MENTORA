<?php
session_start();
include("./teacherheader.php");
include("./connection.php");

if (!isset($_GET['vid'])) {
    echo "<script>alert('No video selected'); window.location='teacherUploadVideo.php';</script>";
    exit();
}

$teacher_id = $_SESSION['user_id'];
$video_id   = intval($_GET['vid']);

// ✅ Fetch video details
$video_q = "SELECT * FROM video WHERE id='$video_id' AND staff='$teacher_id'";
$video_res = mysqli_query($conn, $video_q);

if (!$video_res || mysqli_num_rows($video_res) == 0) {
    echo "<script>alert('Invalid video or not authorized'); window.location='teacherUploadVideo.php';</script>";
    exit();
}

$video = mysqli_fetch_assoc($video_res);
?>

<!-- Page Title -->
<div class="page-title dark-background" style="background-image: url(assets/img/education/showcase-1.webp);">
  <div class="container position-relative">
    <h1>Student Doubts</h1>
    <p>View all doubts posted by students for this video</p>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="index.php">Home</a></li>
        <li><a href="teacherUploadVideo.php">Uploaded Videos</a></li>
        <li class="current">View Doubts</li>
      </ol>
    </nav>
  </div>
</div><!-- End Page Title -->

<section class="section">
  <div class="container">

    <!-- Video Info -->
    <div class="card mb-4 shadow-sm">
      <div class="card-body">
        <h3><?php echo $video['topic']; ?></h3>
        <p><?php echo $video['description']; ?></p>
        <video src="<?php echo $video['video']; ?>" class="img-fluid" controls></video>
        <p class="mt-2"><strong>Department:</strong> <?php echo $video['dept']; ?></p>
        <p><strong>Date:</strong> <?php echo $video['date']; ?></p>
      </div>
    </div>

    <!-- Student Doubts -->
    <div class="card shadow-sm">
      <div class="card-body">
        <h4 class="mb-3">Student Doubts</h4>

        <?php
        // ✅ FIXED: correct table name = doubt , correct column name = vedio_id
    $doubt_q = "SELECT d.*, s.full_name, s.email, s.student_rollno 
            FROM doubt d
            JOIN studentregistration s ON d.student_id = s.id
            WHERE d.vedio_id='$video_id'
            ORDER BY d.id DESC";

        $doubt_res = mysqli_query($conn, $doubt_q);

        if ($doubt_res && mysqli_num_rows($doubt_res) > 0) {
    while ($row = mysqli_fetch_assoc($doubt_res)) {
        ?>
        <div class="border rounded p-3 mb-3">
          <h6 class="fw-bold text-primary">
            <?php echo $row['full_name']; ?> (<?php echo $row['student_rollno']; ?>)
          </h6>
          <p><?php echo nl2br($row['doubt']); ?></p>
          <small class="text-muted"><?php echo $row['date']; ?></small><br>
          <small class="text-muted">Email: <?php echo $row['email']; ?></small>
        </div>
        <?php
    }
} else {
    echo "<p class='text-muted'>No doubts posted yet for this video.</p>";
}

        ?>

      </div>
    </div>
  </div>
</section>

<?php include("./commonfooter.php"); ?>
