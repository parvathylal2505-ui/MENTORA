<?php
session_start();
include 'parentheader.php';
include 'connection.php';

$parent_id = $_SESSION['user_id']; // Logged-in parent
// Get parent details
$qry = "SELECT * FROM parentregistration WHERE id = '$parent_id'";
$res = mysqli_query($conn, $qry);
$parent = mysqli_fetch_assoc($res);

// Get teacher details (linked via staff_id)
$teacher_id = $parent['staff_id'];
$qryT = "SELECT * FROM teacherregistration WHERE id = '$teacher_id'";
$resT = mysqli_query($conn, $qryT);
$teacher = mysqli_fetch_assoc($resT);
?>

<style>
    body {
        background: #f8f9fa;
    }
    .chat-container {
        max-width: 800px;
        margin: auto;
    }
    .chat-card {
        border-radius: 20px;
        overflow: hidden;
    }
    .chat-header {
        background: linear-gradient(135deg, #4e73df, #224abe);
        color: white;
        padding: 15px;
    }
    .chat-body {
        height: 450px;
        overflow-y: auto;
        background: #f1f3f6;
        padding: 15px;
    }
    .chat-bubble {
        padding: 12px 15px;
        border-radius: 20px;
        max-width: 70%;
        word-wrap: break-word;
        font-size: 14px;
    }
    .chat-bubble-parent {
        background: #d1e7dd;
        color: #0f5132;
        border-bottom-right-radius: 0;
    }
    .chat-bubble-teacher {
        background: #0d6efd;
        color: white;
        border-bottom-left-radius: 0;
    }
    .chat-footer {
        background: white;
        padding: 15px;
        border-top: 1px solid #dee2e6;
    }
    textarea {
        resize: none;
    }
</style>
<br><br><br>
<div class="container chat-container mt-5">
    <div class="card shadow chat-card">
        <!-- Chat Header -->
        <div class="chat-header d-flex align-items-center">
            <div class="me-3">
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" width="40" class="rounded-circle">
            </div>
            <h5 class="mb-0">Chat with <?php echo htmlspecialchars($teacher['full_name']); ?></h5>
        </div>

        <!-- Chat Body -->
        <div class="chat-body">
            <?php
            // Get chat history
            $qryChat = "SELECT * FROM chat 
                        WHERE (sender='$parent_id' AND receiver='$teacher_id') 
                        OR (sender='$teacher_id' AND receiver='$parent_id') 
                        ORDER BY time ASC";
            $resChat = mysqli_query($conn, $qryChat);

            if (mysqli_num_rows($resChat) == 0) {
                echo "<p class='text-center text-muted mt-5'>No messages yet. Start the conversation 👋</p>";
            }

            while ($msg = mysqli_fetch_assoc($resChat)) {
                if ($msg['sender'] == $parent_id) { ?>
                    <!-- Parent message -->
                    <div class="d-flex justify-content-end mb-3">
                        <div class="chat-bubble chat-bubble-parent shadow-sm">
                            <?php echo nl2br(htmlspecialchars($msg['msg'])); ?>
                            <div class="text-muted small mt-1" style="font-size: 11px;">
                                <?php echo date("H:i", strtotime($msg['time'])); ?>
                            </div>
                        </div>
                    </div>
                <?php } else { ?>
                    <!-- Teacher message -->
                    <div class="d-flex justify-content-start mb-3">
                        <div class="chat-bubble chat-bubble-teacher shadow-sm">
                            <?php echo nl2br(htmlspecialchars($msg['msg'])); ?>
                            <div class="text-light small mt-1" style="font-size: 11px;">
                                <?php echo date("H:i", strtotime($msg['time'])); ?>
                            </div>
                        </div>
                    </div>
                <?php }
            }
            ?>
        </div>

        <!-- Chat Footer -->
        <div class="chat-footer">
            <form method="post" class="d-flex align-items-center">
                <textarea class="form-control me-2" rows="1" name="msg" placeholder="Type your message..." required></textarea>
                <button class="btn btn-primary px-4" name="send"><i class="bi bi-send-fill"></i> Send</button>
            </form>
        </div>
    </div>
</div>
<br>
<?php
if (isset($_POST['send'])) {
    $msg = mysqli_real_escape_string($conn, $_POST['msg']);
    $qryInsert = "INSERT INTO chat (msg, sender, receiver, time) 
                  VALUES ('$msg', '$parent_id', '$teacher_id', NOW())";
    if (mysqli_query($conn, $qryInsert)) {
        echo "<script>window.location='parentchat.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

include 'commonfooter.php';
?>
