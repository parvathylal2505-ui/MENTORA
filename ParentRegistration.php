<?php
session_start();
include("./teacherheader.php");
include("./connection.php");

$teacher_id = $_SESSION['user_id'];
?>

<!-- Page Title -->
<div class="page-title dark-background" style="background-image: url(assets/img/education/showcase-1.webp);">
  <div class="container position-relative">
    <h1>Parent Registration</h1>
    <p>Esse dolorum voluptatum ullam est sint nemo et est ipsa porro placeat quibusdam quia assumenda numquam molestias.</p>
    <nav class="breadcrumbs">
      <ol>
        <li><a href="index.php">Home</a></li>
        <li class="current">Registration</li>
      </ol>
    </nav>
  </div>
</div><!-- End Page Title -->

<!-- Contact Section -->
<section id="contact" class="contact section">

  <div class="map-section" data-aos="fade-up" data-aos-delay="200">
    <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d48389.78314118045!2d-74.006138!3d40.710059!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a22a3bda30d%3A0xb89d1fe6bc499443!2sDowntown%20Conference%20Center!5e0!3m2!1sen!2sus!4v1676961268712!5m2!1sen!2sus" width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
  </div>

  <!-- Registration Form Section -->
  <div class="container form-container-overlap">
    <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="300">
      <div class="col-lg-10">
        <div class="contact-form-wrapper">
          <h2 class="text-center mb-4">Parent Registration</h2>

          <form action="" method="post" class="">
            <div class="row g-3">

              <div class="col-md-6">
                <div class="form-group">
                  <div class="input-with-icon">
                    <i class="bi bi-person"></i>
                    <input type="text" class="form-control" name="name" placeholder="Full Name" required>
                  </div>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <div class="input-with-icon">
                    <i class="bi bi-envelope"></i>
                    <input type="email" class="form-control" name="email" placeholder="Email Address" required>
                  </div>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <div class="input-with-icon">
                    <i class="bi bi-person-circle"></i>
                    <select class="form-control" name="student" required>
                      <option value="" disabled selected>Select the Student</option>
                      <?php
                      $s = "SELECT * FROM studentregistration where staff_id = '$teacher_id'";
                      $r = mysqli_query($conn, $s);
                      while ($row = mysqli_fetch_array($r)) {
                        echo "<option value='{$row['id']}'>{$row['full_name']}</option>";
                      }
                      ?>
                    </select>
                  </div>
                </div>
              </div>

              <div class="col-md-6">
                <div class="form-group">
                  <div class="input-with-icon">
                    <i class="bi bi-telephone"></i>
                    <input type="tel" class="form-control" name="phone" placeholder="Phone No" required maxlength="10" pattern="[6789][0-9]{9}">
                  </div>
                </div>
              </div>

              <div class="col-md-12">
                <div class="form-group">
                  <div class="input-with-icon">
                    <i class="bi bi-lock"></i>
                    <input type="password" class="form-control" name="password" placeholder="Password" required>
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

<?php
// ✅ Only fetch parents added by this logged-in teacher
$qry = "SELECT t.id, t.staff_id, t.full_name, t.email, t.phone_no, t.student_rollno, 
               l.full_name AS student_name
        FROM parentregistration t 
        INNER JOIN studentregistration l ON t.student_rollno = l.id
        WHERE t.staff_id = '$teacher_id'";

$res = mysqli_query($conn, $qry) or die("Query Error: " . mysqli_error($conn));
?>

<section id="testimonials" class="testimonials section">
  <div class="container section-title" data-aos="fade-up">
    <h2>Registered Parents</h2>
    <p>Here are the registered parents added by you</p>
  </div>

  <div class="container">
    <div class="testimonial-masonry">
      <?php 
      if (mysqli_num_rows($res) > 0) {
        while($row = mysqli_fetch_assoc($res)) { ?>
          <div class="testimonial-item" data-aos="fade-up">
            <div class="testimonial-content">
              <div class="quote-pattern"><i class="bi bi-quote"></i></div>
              <p>
                <strong>Name:</strong> <?= $row['full_name']; ?><br>
                <strong>Email:</strong> <?= $row['email']; ?><br>
                <strong>Phone:</strong> <?= $row['phone_no']; ?><br>
                <strong>P/O :</strong> <?= $row['student_name']; ?><br>
              </p>
            </div>
          </div>
        <?php } 
      } else {
        echo "<p class='text-center'>No parents registered by you yet.</p>";
      }
      ?>
    </div>
  </div>
</section>

<?php include("commonfooter.php"); ?>

<?php
// ✅ Handle Parent Registration
if (isset($_POST['register'])){
  $rollno   = $_POST['student'];
  $name     = $_POST['name'];
  $email    = $_POST['email'];
  $phone    = $_POST['phone'];
  $password = $_POST['password'];

  $q = "SELECT COUNT(*) as cnt FROM `parentregistration` WHERE `email`='$email'";
  $e = mysqli_query($conn,$q);
  $f = mysqli_fetch_array($e);

  if ($f['cnt'] > 0){
    echo "<script>alert('Email already exists!')</script>";
  } else {
    $qry = "INSERT INTO parentregistration(staff_id, student_rollno, full_name, email, phone_no) 
            VALUES ('$teacher_id','$rollno','$name','$email','$phone')";
    $res = mysqli_query($conn,$qry);

    $qryLog = "INSERT INTO login(user_id,user_name,password,user_type,status) 
               VALUES ((SELECT MAX(id) FROM parentregistration), '$email','$password','parent','active')";
    $res2 = mysqli_query($conn,$qryLog);

    if($res && $res2){
        echo "<script>alert('Registration successful')</script>";
        echo "<script>window.location.href='ParentRegistration.php';</script>";
    } else {
        echo "<script>alert('Error Occurred')</script>"; 
    }
  }
}
?>
      