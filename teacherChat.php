<?php
session_start();
include 'teacherheader.php';
include 'connection.php';

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first');window.location='login.php';</script>";
    exit();
}

$teacher_id = $_SESSION['user_id']; // Logged-in teacher

// Fetch all parents linked to this teacher
$qryParents = "SELECT * FROM parentregistration WHERE staff_id = '$teacher_id'";
$resParents = mysqli_query($conn, $qryParents);

// Selected parent (via GET param)
$selected_parent_id = isset($_GET['parent_id']) ? $_GET['parent_id'] : null;
?>
<style>
    body {
        background: #f8f9fa;
    }
    .chat-container {
        max-width: 1100px;
        margin: auto;
    }
    .chat-card {
        border-radius: 20px;
        overflow: hidden;
    }
    .chat-list {
        height: 500px;
        overflow-y: auto;
        background: #fff;
        border-right: 1px solid #dee2e6;
    }
    .chat-list .list-group-item {
        cursor: pointer;
        border: none;
        border-bottom: 1px solid #f1f1f1;
    }
    .chat-list .list-group-item:hover {
        background: #f1f3f6;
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
    .chat-bubble-teacher {
        background: #d1e7dd;
        color: #0f5132;
        border-bottom-right-radius: 0;
    }
    .chat-bubble-parent {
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
        <div class="row g-0">
            <!-- Parent List -->
            <div class="col-md-4 chat-list">
                <h5 class="p-3 border-bottom">Parents</h5>
                <div class="list-group list-group-flush">
                    <?php
                    if (mysqli_num_rows($resParents) == 0) {
                        echo "<p class='text-center text-muted mt-3'>No parents registered under you</p>";
                    } else {
                        while ($p = mysqli_fetch_assoc($resParents)) {
                            $active = ($selected_parent_id == $p['id']) ? "active" : "";
                            echo "<a href='teacherchat.php?parent_id={$p['id']}' 
                                    class='list-group-item list-group-item-action $active'>
                                    <strong>" . htmlspecialchars($p['full_name']) . "</strong><br>
                                    <small class='text-muted'>" . htmlspecialchars($p['email']) . "</small>
                                  </a>";
                        }
                    }
                    ?>
                </div>
            </div>

            <!-- Chat Window -->
            <div class="col-md-8 d-flex flex-column">
                <?php if ($selected_parent_id) { 
                    // Get parent details
                    $qryP = "SELECT * FROM parentregistration WHERE id='$selected_parent_id'";
                    $resP = mysqli_query($conn, $qryP);
                    $parent = mysqli_fetch_assoc($resP);
                ?>
                    <!-- Chat Header -->
                    <div class="p-3 border-bottom bg-white">
                        <h5 class="mb-0">Chat with <?php echo htmlspecialchars($parent['full_name']); ?></h5>
                    </div>

                    <!-- Chat Body -->
                    <div class="chat-body flex-grow-1">
                        <?php
                        $qryChat = "SELECT * FROM chat 
                                    WHERE (sender='$teacher_id' AND receiver='$selected_parent_id') 
                                    OR (sender='$selected_parent_id' AND receiver='$teacher_id') 
                                    ORDER BY time ASC";
                        $resChat = mysqli_query($conn, $qryChat);

                        if (mysqli_num_rows($resChat) == 0) {
                            echo "<p class='text-center text-muted mt-5'>No messages yet</p>";
                        }

                        while ($msg = mysqli_fetch_assoc($resChat)) {
                            if ($msg['sender'] == $teacher_id) { ?>
                                <!-- Teacher message -->
                                <div class="d-flex justify-content-end mb-3">
                                    <div class="chat-bubble chat-bubble-teacher shadow-sm">
                                        <?php echo nl2br(htmlspecialchars($msg['msg'])); ?>
                                        <div class="text-muted small mt-1" style="font-size: 11px;">
                                            <?php echo date("H:i", strtotime($msg['time'])); ?>
                                        </div>
                                    </div>
                                </div>
                            <?php } else { ?>
                                <!-- Parent message -->
                                <div class="d-flex justify-content-start mb-3">
                                    <div class="chat-bubble chat-bubble-parent shadow-sm">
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

                <?php } else { ?>
                    <div class="d-flex align-items-center justify-content-center h-100">
                        <p class="text-muted">Select a parent from the list to start chatting 👈</p>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
<br>
<?php
// Insert new message
if (isset($_POST['send']) && $selected_parent_id) {
    $msg = mysqli_real_escape_string($conn, $_POST['msg']);
    $qryInsert = "INSERT INTO chat (msg, sender, receiver, time) 
                  VALUES ('$msg', '$teacher_id', '$selected_parent_id', NOW())";
    if (mysqli_query($conn, $qryInsert)) {
        echo "<script>window.location='teacherchat.php?parent_id=$selected_parent_id';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

include 'commonfooter.php';
?>
