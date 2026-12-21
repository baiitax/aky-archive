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
          <h1 class="h3 mb-4 text-gray-800">Add New Visitation</h1>

          <div class="row">

            <div class="col-lg-12">

              <!-- Basic Card Example -->
              <div class="card shadow mb-4">
                <div class="card-header py-3">
                  <h6 class="m-0 font-weight-bold text-primary">Visitation Information</h6>
                </div>
                <div class="card-body">
                  <form action="actions/governor_visitation_actions.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    <input type="hidden" name="action" value="create">
                    <div class="form-group">
                      <label for="title">Title</label>
                      <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="form-group">
                      <label for="description">Description</label>
                      <textarea class="form-control" id="description" name="description" rows="10"></textarea>
                    </div>
                    <div class="form-group">
                      <label for="visitation_date">Visitation Date</label>
                      <input type="date" class="form-control" id="visitation_date" name="visitation_date" required>
                    </div>
                    <div class="form-group">
                      <label for="location">Location</label>
                      <input type="text" class="form-control" id="location" name="location">
                    </div>
                    <div class="form-group">
                      <label for="featured_image">Featured Image</label>
                      <input type="file" class="form-control-file" id="featured_image" name="featured_image">
                    </div>
                    <div class="form-group">
                      <label for="video_url">Video URL</label>
                      <input type="url" class="form-control" id="video_url" name="video_url">
                    </div>
                    <div class="form-group">
                      <label for="gallery">Image Gallery (optional)</label>
                      <input class="form-control-file" type="file" id="gallery" name="gallery[]" multiple accept="image/*">
                      <small class="form-text text-muted">You can select multiple images.</small>
                    </div>
                    <button type="submit" class="btn btn-success">Submit</button>
                    <a href="governor-visitations.php" class="btn btn-secondary">Cancel</a>
                  </form>
                </div>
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
<script src="../assets/vendor/tinymce/tinymce.min.js"></script>
<script>
    tinymce.init({
        selector: '#description',
        plugins: 'advlist autolink lists link image charmap print preview anchor searchreplace visualblocks code fullscreen insertdatetime media table paste code help wordcount',
        toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help'
    });
</script>
