<?php
session_start();
include("./studentheader.php");
include("./connection.php");

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first!');window.location.href='login.php';</script>";
    exit();
}

$student_id = $_SESSION['user_id'];

// get video id
if (!isset($_GET['id'])) {
    echo "<script>alert('No video selected');window.location.href='studentVideos.php';</script>";
    exit();
}
$video_id = intval($_GET['id']);

// fetch video details
$video_q = "SELECT * FROM video WHERE id='$video_id'";
$video_res = mysqli_query($conn, $video_q) or die("Video Query Failed: " . mysqli_error($conn));
$video_row = mysqli_fetch_assoc($video_res);

// handle doubt post
if (isset($_POST['submit_doubt'])) {
    $doubt = mysqli_real_escape_string($conn, $_POST['doubt']);

    if (!empty($doubt)) {
        $insert = "INSERT INTO doubt (vedio_id, doubt, student_id) 
                   VALUES('$video_id', '$doubt', '$student_id')";
        if (!mysqli_query($conn, $insert)) {
            echo "<script>alert('Error saving doubt: " . mysqli_error($conn) . "');</script>";
        } else {
            echo "<script>location.href='studentDoubt.php?id=$video_id';</script>";
        }
    }
}
?>

<!-- Page Title -->
<div class="page-title dark-background" style="background-image: url(assets/img/education/showcase-1.webp);">
  <div class="container position-relative">
    <h1>Video Doubts</h1>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="index.php">Home</a></li>
        <li><a href="studentVideos.php">Videos</a></li>
        <li class="current">Doubts</li>
      </ol>
    </nav>
  </div>
</div><!-- End Page Title -->

<!-- Video Section -->
<section class="section">
  <div class="container">
    <!-- Video Info -->
    <div class="mb-4">
      <h2><?php echo htmlspecialchars($video_row['topic']); ?></h2>
      <p><?php echo htmlspecialchars($video_row['description']); ?></p>
      <video src="<?php echo htmlspecialchars($video_row['video']); ?>" class="w-100 mb-4" controls></video>
    </div>

    <!-- Post Doubt Form -->
    <div class="card mb-4 shadow-sm">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Post Your Doubt</h5>
      </div>
      <div class="card-body">
        <form method="POST">
          <div class="mb-3">
            <textarea name="doubt" class="form-control" rows="3" placeholder="Write your doubt here..." required></textarea>
          </div>
          <button type="submit" name="submit_doubt" class="btn btn-primary">Post Doubt</button>
        </form>
      </div>
    </div>

    <!-- Doubt List -->
    <h4 class="mb-3">All Doubts</h4>
    <?php
    $dq = "SELECT d.doubt, d.date, s.full_name 
           FROM doubt d 
           JOIN studentregistration s ON d.student_id = s.id 
           WHERE d.vedio_id = '$video_id' 
           ORDER BY d.id DESC";
    $dres = mysqli_query($conn, $dq);

    if (!$dres) {
        echo "<div class='alert alert-danger'>Query Failed: " . mysqli_error($conn) . "</div>";
    } elseif (mysqli_num_rows($dres) > 0) {
        while ($drow = mysqli_fetch_assoc($dres)) {
            echo "<div class='alert alert-light border p-3 mb-2'>
                    <strong>" . htmlspecialchars($drow['full_name']) . "</strong><br>
                    " . nl2br(htmlspecialchars($drow['doubt'])) . "<br>
                    <small class='text-muted'>" . $drow['date'] . "</small>
                  </div>";
        }
    } else {
        echo "<p class='text-muted'>No doubts posted yet for this video.</p>";
    }
    ?>
  </div>
</section>

<?php include("commonfooter.php"); ?>
