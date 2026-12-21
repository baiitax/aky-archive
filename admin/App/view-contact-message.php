<?php 
include 'includes/header.php'; 

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error_message'] = "Invalid message ID.";
    header('Location: contact-messages.php');
    exit;
}

$id = $_GET['id'];

// Mark as read
$update_stmt = $conn->prepare("UPDATE contact_messages SET status = 'read' WHERE id = ? AND status = 'unread'");
$update_stmt->bind_param("i", $id);
$update_stmt->execute();
$update_stmt->close();

// Fetch message
$stmt = $conn->prepare("SELECT * FROM contact_messages WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    $_SESSION['error_message'] = "Message not found.";
    header('Location: contact-messages.php');
    exit;
}
$message = $result->fetch_assoc();
$stmt->close();
?>

<div class="pagetitle">
  <h1>View Message</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.php">Home</a></li>
      <li class="breadcrumb-item"><a href="contact-messages.php">Contact Messages</a></li>
      <li class="breadcrumb-item active">View</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<section class="section profile">
  <div class="row">
    <div class="col-xl-8">

      <div class="card">
        <div class="card-body pt-3">
          <h5 class="card-title">Message Details</h5>

            <?php
            if (isset($_SESSION['error_message'])) {
                echo '<div class="alert alert-danger">' . $_SESSION['error_message'] . '</div>';
                unset($_SESSION['error_message']);
            }
            ?>

          <div class="row">
            <div class="col-lg-3 col-md-4 label ">From</div>
            <div class="col-lg-9 col-md-8"><?php echo htmlspecialchars($message['name']); ?></div>
          </div>

          <div class="row">
            <div class="col-lg-3 col-md-4 label">Email</div>
            <div class="col-lg-9 col-md-8"><a href="mailto:<?php echo htmlspecialchars($message['email']); ?>"><?php echo htmlspecialchars($message['email']); ?></a></div>
          </div>

          <div class="row">
            <div class="col-lg-3 col-md-4 label">Subject</div>
            <div class="col-lg-9 col-md-8"><?php echo htmlspecialchars($message['subject']); ?></div>
          </div>

          <div class="row">
            <div class="col-lg-3 col-md-4 label">Received</div>
            <div class="col-lg-9 col-md-8"><?php echo date('F j, Y, g:i a', strtotime($message['created_at'])); ?></div>
          </div>

          <hr>
          <p class="mt-3"><?php echo nl2br(htmlspecialchars($message['message'])); ?></p>

        </div>
      </div>

    </div>

    <div class="col-xl-4">
      <div class="card">
        <div class="card-body pt-3">
          <h5 class="card-title">Reply via Email</h5>
          <form action="actions/contact_actions.php" method="POST">
              <input type="hidden" name="action" value="reply">
              <input type="hidden" name="id" value="<?php echo $message['id']; ?>">
              <input type="hidden" name="recipient_email" value="<?php echo htmlspecialchars($message['email']); ?>">
              <input type="hidden" name="original_subject" value="<?php echo htmlspecialchars($message['subject']); ?>">
              
              <div class="mb-3">
                  <label for="reply_subject" class="form-label">Subject</label>
                  <input type="text" class="form-control" id="reply_subject" name="reply_subject" value="Re: <?php echo htmlspecialchars($message['subject']); ?>" required>
              </div>
              <div class="mb-3">
                  <label for="reply_message" class="form-label">Message</label>
                  <textarea class="form-control" id="reply_message" name="reply_message" rows="10" required></textarea>
              </div>
              <div class="text-center">
                <button type="submit" class="btn btn-primary">Send Reply</button>
              </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>