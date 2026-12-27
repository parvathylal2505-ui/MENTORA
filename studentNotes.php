<?php
session_start();
include("./studentheader.php");
include("./connection.php");

$student_id = $_SESSION['user_id'];
?>

<!-- Page Title -->
<div class="page-title dark-background" style="background-image: url(assets/img/education/showcase-1.webp);">
  <div class="container position-relative">
    <h1>Upload Notes</h1>
    <p>Esse dolorum voluptatum ullam est sint nemo et est ipsa porro placeat quibusdam quia assumenda numquam molestias.</p>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="index.php">Home</a></li>
        <li class="current">View Notes</li>
      </ol>
    </nav>
  </div>
</div><!-- End Page Title -->






<!-- Recent News Section -->
    <section id="recent-news" class="recent-news section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Uploaded Notes</h2>
        <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">


        <?php
        $dept = "SELECT department FROM studentregistration WHERE id='$student_id'";
        $dept_res = mysqli_query($conn, $dept);
        $dept_row = mysqli_fetch_array($dept_res);
        $q="SELECT * FROM note WHERE dept='".$dept_row['department']."' ORDER BY id DESC";
        // echo $q;
        $res=mysqli_query($conn,$q);    
        while($row=mysqli_fetch_array($res))
        {
        ?>
          <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <article>

              <embed src="<?php echo $row['note']; ?>" 
                style="overflow: hidden;" 
                class="viewpdf" 
                type="application/pdf" 
                width="100%" height="325"
              >

            <!-- Fullscreen Button -->
            <div style="margin-top:10px; text-align:right;">
              <a href="<?php echo $row['note']; ?>" target="_blank" class="btn btn-primary btn-sm">
                View Fullscreen
              </a>
            </div>

              <p class="post-category"><?php echo $row['topic']; ?></p>

              <h2 class="title">
                <a href="blog-details.html"><?php echo $row['description']; ?></a>
              </h2>

              <div class="d-flex align-items-center">
                <!-- <img src="assets/img/person/person-f-12.webp" alt="" class="img-fluid post-author-img flex-shrink-0"> -->
                <div class="post-meta">
                  <p class="post-author"><?php echo $row['dept']; ?></p>
                  <p class="post-date">
                    <time datetime="2022-01-01"><?php echo $row['date']; ?></time>
                  </p>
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
