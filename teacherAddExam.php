<?php
session_start();
include("./teacherheader.php");
include("./connection.php");

$teacher_id = $_SESSION['user_id'];
?>

<!-- Page Title -->
<div class="page-title dark-background" style="background-image: url(assets/img/education/showcase-1.webp);">
  <div class="container position-relative">
    <h1>Exams</h1>
    <p>Esse dolorum voluptatum ullam est sint nemo et est ipsa porro placeat quibusdam quia assumenda numquam molestias.</p>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="index.php">Home</a></li>
        <li class="current">Exams</li>
      </ol>
    </nav>
  </div>
</div><!-- End Page Title -->

<!-- Contact Section -->
<section id="contact" class="contact section">

  <!-- <div class="map-section" data-aos="fade-up" data-aos-delay="200">
    <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d48389.78314118045!2d-74.006138!3d40.710059!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a22a3bda30d%3A0xb89d1fe6bc499443!2sDowntown%20Conference%20Center!5e0!3m2!1sen!2sus!4v1676961268712!5m2!1sen!2sus" width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
  </div> -->
<br><br><br><br>
  <!-- Registration Form Section -->
  <div class="container form-container-overlap">
    <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="300">
      <div class="col-lg-10">
        <div class="contact-form-wrapper">
          <h2 class="text-center mb-4">Upload Question Paper</h2>

          <form action="" method="post" class="" enctype="multipart/form-data">
            <div class="row g-3">

              <div class="col-md-6">
                <div class="form-group">
                  <div class="input-with-icon">
                    <i class="bi bi-person"></i>
                    <input type="text" class="form-control" name="topic" placeholder="Exam title" required>
                  </div>
                </div>
              </div>


               <div class="col-md-6">
                <div class="form-group">
                  <div class="input-with-icon">
                    <i class="bi bi-person-circle"></i>
                    <select class="form-control" name="department" required>
                      <option value="" disabled selected>Select Department</option>
                      <?php
                      $s = "SELECT DISTINCT department FROM studentregistration";
                      $r = mysqli_query($conn, $s);
                      while ($row = mysqli_fetch_array($r)) {
                        echo "<option value='{$row['department']}'>{$row['department']}</option>";
                      }
                      ?>
                    </select>
                  </div>
                </div>
              </div>


              <div class="col-12">
                    <div class="form-group">
                      <div class="input-with-icon">
                        <i class="bi bi-geo-alt" style="position:absolute; top:25px; left:8px; font-size:1.2rem;"></i>
                        <textarea class="form-control" name="description" placeholder="Instructions" style="height: 180px" required=""></textarea>
                      </div>
                    </div>
                  </div>

              <div class="col-md-12">
                <div class="form-group">
                  <div class="input-with-icon">
                    <i class="bi bi-file-earmark-play"></i>
                    <input type="file" class="form-control" accept=".pdf" name="qpaper" placeholder="Upload Question Paper" required>
                  </div>
                </div>
              </div>


              <div class="col-12 text-center">
                <button type="submit" name="register" class="btn btn-primary btn-submit">SUBMIT</button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

</section><!-- /Contact Section -->


<!-- Recent News Section -->
    <section id="recent-news" class="recent-news section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Uploaded Exams</h2>
        <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">


        <?php
        $q="SELECT * FROM exam WHERE staff='$teacher_id' ORDER BY id DESC";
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
                  <a href="teacherExamSubmissions.php?eid=<?php echo $row['id']; ?>" class="btn btn-primary">View Submissions</a>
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
// ✅ Handle Parent Registration
if (isset($_POST['register'])){
  $topic   = $_POST['topic'];
  $department  = $_POST['department'];
  $description    = $_POST['description'];
  $folder = 'media/';
  $file = $folder . basename($_FILES['qpaper']['name']);
  move_uploaded_file($_FILES['qpaper']['tmp_name'],$file);

  // Insert user data
        $qry2 = "INSERT INTO `exam` (`title`,`instructions`,`file`,`dept`,`staff`) VALUES ('$topic','$description','$file','$department','$teacher_id')";
        // echo $qry2;
        $insertUser = mysqli_query($conn, $qry2);
        
        // Insert login data
        if ($insertUser) {

                echo "<script>alert('Question Paper Added successfully');</script>";
                echo "<script>window.location.href='teacherAddExam.php';</script>";

        } else {
            echo "<script>alert('Failed to Add')</script>";
        }
}
?>
      