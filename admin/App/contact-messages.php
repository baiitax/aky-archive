<?php include 'includes/header.php'; ?>

<div class="pagetitle">
  <h1>Contact Messages</h1>
  <nav>
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="index.php">Home</a></li>
      <li class="breadcrumb-item active">Contact Messages</li>
    </ol>
  </nav>
</div><!-- End Page Title -->

<section class="section">
  <div class="row">
    <div class="col-lg-12">

      <div class="card">
        <div class="card-body">
          <h5 class="card-title">All Messages</h5>

            <?php
            if (isset($_SESSION['success_message'])) {
                echo '<div class="alert alert-success">' . $_SESSION['success_message'] . '</div>';
                unset($_SESSION['success_message']);
            }
            if (isset($_SESSION['error_message'])) {
                echo '<div class="alert alert-danger">' . $_SESSION['error_message'] . '</div>';
                unset($_SESSION['error_message']);
            }
            ?>

          <!-- Table with stripped rows -->
          <table class="table datatable">
            <thead>
              <tr>
                <th scope="col">#</th>
                <th scope="col">Name</th>
                <th scope="col">Subject</th>
                <th scope="col">Date</th>
                <th scope="col">Status</th>
                <th scope="col">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $sql = "SELECT id, name, email, subject, created_at, status FROM contact_messages ORDER BY created_at DESC";
              $result = $conn->query($sql);
              if ($result->num_rows > 0) {
                $count = 1;
                while($row = $result->fetch_assoc()) {
                  $status_class = $row['status'] == 'read' ? 'success' : ($row['status'] == 'unread' ? 'warning' : 'secondary');
                  echo "<tr>";
                  echo "<th scope='row'>" . $count++ . "</th>";
                  echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                  echo "<td>" . htmlspecialchars($row['subject']) . "</td>";
                  echo "<td>" . date('M d, Y H:i', strtotime($row['created_at'])) . "</td>";
                  echo "<td><span class='badge bg-{$status_class}'>" . ucfirst($row['status']) . "</span></td>";
                  echo "<td>
                          <a href='./view-contact-message.php?id=" . $row['id'] . "' class='btn btn-info btn-sm' title='View Message'><i class='ti ti-eye'></i></a>
                          <a href='../actions/contact_actions.php?action=delete&id=" . $row['id'] . "' class='btn btn-danger btn-sm' title='Delete Message' onclick='return confirm(\"Are you sure you want to delete this message?\")'><i class='ti ti-trash'></i></a>
                        </td>";
                  echo "</tr>";
                }
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>