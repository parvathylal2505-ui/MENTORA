<?php
session_start();
include("./studentheader.php");
include("./connection.php");

$student_id = $_SESSION['user_id'];
?>

<!-- Page Title -->
<div class="page-title dark-background" style="background-image: url(assets/img/education/showcase-1.webp);">
  <div class="container position-relative">
    <h1>Uploaded Videos</h1>
    <p>Esse dolorum voluptatum ullam est sint nemo et est ipsa porro placeat quibusdam quia assumenda numquam molestias.</p>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="index.php">Home</a></li>
        <li class="current">Uploaded Videos</li>
      </ol>
    </nav>
  </div>
</div><!-- End Page Title -->


<!-- Recent News Section -->
<section id="recent-news" class="recent-news section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Uploaded Videos</h2>
    <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
  </div><!-- End Section Title -->

  <div class="container">
    <div class="row gy-4">

      <?php
      // Get student department
      $dept = "SELECT department FROM studentregistration WHERE id='$student_id'";
      $dept_res = mysqli_query($conn, $dept);
      $dept_row = mysqli_fetch_array($dept_res);

      // Get videos for department
      $q = "SELECT * FROM video WHERE dept='" . $dept_row['department'] . "' ORDER BY id DESC";
      $res = mysqli_query($conn, $q);

      while ($row = mysqli_fetch_array($res)) {
          $video_id = $row['id'];

          // check if student already marked completed
          $check = "SELECT * FROM v_attendence WHERE vedio_id='$video_id' AND student_id='$student_id'";
          $res_check = mysqli_query($conn, $check);
          $already_done = mysqli_num_rows($res_check) > 0;
          ?>
          <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <article>
              <div class="post-img">
                <video src="<?php echo $row['video']; ?>" class="img-fluid" controls></video>
              </div>

              <p class="post-category"><?php echo $row['topic']; ?></p>

              <h2 class="title">
                <a href="#"><?php echo $row['description']; ?></a>
              </h2>

              <div class="d-flex align-items-center">
                <div class="post-meta">
                  <p class="post-author"><?php echo $row['dept']; ?></p>
                  <p class="post-date">
                    <time datetime="2022-01-01"><?php echo $row['date']; ?></time>
                  </p>

                  <?php if ($already_done) { ?>
                    <span class="badge bg-success">Completed</span>
                  <?php } else { ?>
                    <a href="studentVideos.php?id=<?php echo $video_id; ?>" class="btn btn-primary btn-sm">Mark Completed</a>
                  <?php } ?>

                 <a href="studentDoubt.php?id=<?php echo $video_id; ?>" class="btn btn-secondary btn-sm">Post Doubt</a>

                </div>
              </div>
            </article>
          </div><!-- End post list item -->
      <?php } ?>

    </div><!-- End recent posts list -->
  </div>
</section><!-- /Recent News Section -->


<?php include("commonfooter.php"); ?>


<?php
// Handle marking completed
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // avoid duplicate insert
    $check = "SELECT * FROM v_attendence WHERE vedio_id='$id' AND student_id='$student_id'";
    $res_check = mysqli_query($conn, $check);

    if (mysqli_num_rows($res_check) == 0) {
        $u = "INSERT INTO `v_attendence` (vedio_id, student_id) VALUES('$id','$student_id')";
        mysqli_query($conn, $u);
    }

    echo '<script>location.href="studentVideos.php"</script>';
}
?>
