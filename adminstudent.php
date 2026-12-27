<?php
include 'adminheader.php';
include 'connection.php';

$qry = "SELECT t.id, t.staff_id,t.student_rollno,t.full_name, t.email, t.phone, t.department, l.status, l.login_id 
        FROM studentregistration t 
        INNER JOIN login l ON t.id = l.user_id 
        WHERE l.user_type='student'";
$res = mysqli_query($conn, $qry);
?>





<br><br><br>
<!-- Testimonials Section -->
<section id="testimonials" class="testimonials section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Students</h2>
    <p>Here are the registered students and their details</p>
  </div>
  <!-- End Section Title -->

  <div class="container">
    <div class="testimonial-masonry">
  
      <?php while($row = mysqli_fetch_assoc($res)) { ?>
        <div class="testimonial-item" data-aos="fade-up">
          <div class="testimonial-content">

            <!-- Quote pattern icon (keeps testimonial style) -->
            <div class="quote-pattern">
              <i class="bi bi-quote"></i>
            </div>

            <!-- Student details -->
            <p>
              <strong>Name:</strong> <?php echo $row['full_name']; ?><br>
              <strong>Staff ID:</strong> <?php echo $row['staff_id']; ?><br>
              <strong>Student Rollno:</strong> <?php echo $row['student_rollno']; ?><br>
              <strong>Email:</strong> <?php echo $row['email']; ?><br>
              <strong>Phone:</strong> <?php echo $row['phone']; ?><br>
              <strong>Department:</strong> <?php echo $row['department']; ?><br>
              <strong>Status:</strong> <?php echo ucfirst($row['status']); ?>
            </p>

            

          </div>
        </div>
      <?php } ?>

    </div>
  </div>
</section>
<!-- /Testimonials Section -->

<?php
include 'adminfooter.php';
?>