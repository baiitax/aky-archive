<?php
    include 'includes/header.php';
?>

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

      <!-- Main Content -->
      <div id="content">

        <!-- Begin Page Content -->
        <div class="container-fluid">

          <!-- Page Heading -->
          <h1 class="h3 mb-2 text-gray-800">Governor's Visitations</h1>
          <p class="mb-4">Manage governor's visitations here.</p>

          <!-- DataTales Example -->
          <div class="card shadow mb-4">
            <div class="card-header py-3">
              <h6 class="m-0 font-weight-bold text-primary">Visitations List
                <a href="add-governor-visitation.php" class="btn btn-primary float-right">Add New</a>
              </h6>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Title</th>
                      <th>Visitation Date</th>
                      <th>Location</th>
                      <th>Featured Image</th>
                      <th>Views</th>
                      <th>Gallery</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tfoot>
                    <tr>
                      <th>ID</th>
                      <th>Title</th>
                      <th>Visitation Date</th>
                      <th>Location</th>
                      <th>Featured Image</th>
                      <th>Views</th>
                      <th>Gallery</th>
                      <th>Actions</th>
                    </tr>
                  </tfoot>
                  <tbody>
                    <?php
                      $sql = "SELECT id, title, visitation_date, location, featured_image, views, gallery FROM governor_visitations ORDER BY visitation_date DESC";
                      $result = $conn->query($sql);

                      if ($result->num_rows > 0) {
                        // output data of each row
                        while($row = $result->fetch_assoc()) {
                          echo "<tr>";
                          echo "<td>" . htmlspecialchars($row["id"]) . "</td>";
                          echo "<td>" . htmlspecialchars($row["title"]) . "</td>";
                          echo "<td>" . htmlspecialchars($row["visitation_date"]) . "</td>";
                          echo "<td>" . htmlspecialchars($row["location"]) . "</td>";
                          echo "<td><img src='../../" . htmlspecialchars($row["featured_image"]) . "' alt='Featured Image' width='100'></td>";
                          echo "<td>" . htmlspecialchars($row["views"]) . "</td>";
                          $gallery_images = json_decode($row['gallery'] ?? '[]', true);
                          $gallery_count = is_array($gallery_images) ? count($gallery_images) : 0;
                          echo "<td>" . $gallery_count . " " . ($gallery_count === 1 ? 'image' : 'images') . "</td>";
                          echo "<td>
                                  <a href='edit-governor-visitation.php?id=" . htmlspecialchars($row["id"]) . "' class='btn btn-sm btn-primary'>Edit</a>
                                  <a href='#' class='btn btn-sm btn-danger' data-toggle='modal' data-target='#deleteModal' data-id='" . htmlspecialchars($row["id"]) . "'>Delete</a>
                                </td>";
                          echo "</tr>";
                        }
                      } else {
                        echo "<tr><td colspan='8'>No visitations found</td></tr>";
                      }
                    ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>

        </div>
        <!-- /.container-fluid -->

      </div>
      <!-- End of Main Content -->

      <?php
        include 'includes/footer.php';
      ?>

    </div>
    <!-- End of Content Wrapper -->

  </div>
  <!-- End of Page Wrapper -->

  <!-- Scroll to Top Button-->
  <a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
  </a>

  <!-- Delete Modal-->
  <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Confirm Delete?</h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body">Are you sure you want to delete this visitation? This action cannot be undone.</div>
        <div class="modal-footer">
          <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
          <a class="btn btn-danger" id="deleteButton" href="#">Delete</a>
        </div>
      </div>
    </div>
  </div>

  <script>
    $('#deleteModal').on('show.bs.modal', function (event) {
      var button = $(event.relatedTarget); // Button that triggered the modal
      var id = button.data('id'); // Extract info from data-* attributes
      var modal = $(this);
      modal.find('#deleteButton').attr('href', 'actions/governor_visitation_actions.php?action=delete&id=' + id + '&csrf_token=<?php echo $_SESSION['csrf_token']; ?>');
    });
  </script>



<link href="assets/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
<script src="assets/vendor/datatables/jquery.dataTables.min.js"></script>
<script src="assets/vendor/datatables/dataTables.bootstrap4.min.js"></script>
<script src="assets/js/demo/datatables-demo.js"></script>
