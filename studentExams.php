<?php
session_start();
include("./studentheader.php");
include("./connection.php");

$student_id = $_SESSION['user_id'];
?>

<!-- Page Title -->
<div class="page-title dark-background" style="background-image: url(assets/img/education/showcase-1.webp);">
  <div class="container position-relative">
    <h1>Exams</h1>
    <p>Esse dolorum voluptatum ullam est sint nemo et est ipsa porro placeat quibusdam quia assumenda numquam molestias.</p>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="index.php">Home</a></li>
        <li class="current">View Exams</li>
      </ol>
    </nav>
  </div>
</div><!-- End Page Title -->






<!-- Recent News Section -->
    <section id="recent-news" class="recent-news section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Complete your Exams</h2>
        <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">


        <?php
        $dept = "SELECT department FROM studentregistration WHERE id='$student_id'";
        $dept_res = mysqli_query($conn, $dept);
        $dept_row = mysqli_fetch_array($dept_res);
        $q="SELECT * FROM exam WHERE dept='".$dept_row['department']."' ORDER BY id DESC";
        // echo $q;
        $res=mysqli_query($conn,$q);    
        while($row=mysqli_fetch_array($res))
        {
        ?>
          <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <article>

              <embed src="<?php echo $row['file']; ?>" 
                style="overflow: hidden;" 
                class="viewpdf" 
                type="application/pdf" 
                width="100%" height="325"
              >

            <!-- Fullscreen Button -->
            <div style="margin-top:10px; text-align:right;">
              <a href="<?php echo $row['file']; ?>" target="_blank" class="btn btn-primary btn-sm">
                View Fullscreen
              </a>
            </div>

              <p class="post-category"><?php echo $row['title']; ?></p>

              <h2 class="title">
                <a href="blog-details.html"><?php echo $row['instructions']; ?></a>
              </h2>

              <div class="d-flex align-items-center">
                <!-- <img src="assets/img/person/person-f-12.webp" alt="" class="img-fluid post-author-img flex-shrink-0"> -->
                <div class="post-meta">
                  <p class="post-author"><?php echo $row['dept']; ?></p>
                  <p class="post-date">
                    <time datetime="2022-01-01"><?php echo $row['date']; ?></time>
                  </p>
            

            
            <div class="mt-3">
                <?php
            $check = "select * from answer where student='$student_id' and exam='".$row['id']."'";
            $check_res = mysqli_query($conn, $check);

            if(mysqli_num_rows($check_res)>0) {
                $answerRow = mysqli_fetch_assoc($check_res);
                    echo '<p class="text-success fw-bold">✅ You already submitted your answer on ' . $answerRow['date'] . '</p>';
                    echo '<a href="' . $answerRow['file'] . '" target="_blank" class="btn btn-primary btn-sm">View Uploaded File</a>';
            } else {
                // Not submitted yet → Show form
            ?>
              <form action="" method="POST" enctype="multipart/form-data" class="mt-3">
                <div class="mb-3">
                  <label for="examFile" class="form-label fw-bold">Upload Your Answer</label>
                  <input class="form-control" type="file" id="examFile" name="exam_file" required>
                  <input type="hidden" name="exam_id" value="<?php echo $row['id']; ?>">
                    </div>
                    <button type="submit" name="register" class="btn btn-success w-100">
                      <i class="bi bi-upload"></i> Submit Answer
                    </button>
                  </form>
            <?php
            } ?>


                </div>
              </div>

            </article>
          </div><!-- End post list item -->
        <?php
        }
        ?>

        </div><!-- End recent posts list -->

      </div>

    </section><!-- /Recent News Section -->


<?php include("commonfooter.php"); ?>


<?php
if (isset($_REQUEST['register'])){
  $exam_id=$_REQUEST['exam_id'];

  $folder = 'media/';
  $file = $folder . basename($_FILES['exam_file']['name']);
  move_uploaded_file($_FILES['exam_file']['tmp_name'],$file);

  // Insert user data
        $qry2 = "INSERT INTO `answer` (`student`,`exam`,`file`) VALUES ('$student_id','$exam_id','$file')";
        // echo $qry2;
        $insertUser = mysqli_query($conn, $qry2);
        
        // Insert login data
        if ($insertUser) {

                echo "<script>alert('Answer Submitted successfully');</script>";
                echo "<script>window.location.href='studentExams.php';</script>";

        } else {
            echo "<script>alert('Failed to Submit Answer')</script>";
        }
}
?>