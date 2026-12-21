<?php
require_once __DIR__ . '/includes/init.php';

// Start session and check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to login page if not logged in
    header('Location: login.php');
    exit();
}

// Fetch user data from DB to ensure it's up-to-date
$stmt = $conn->prepare("SELECT full_name, email, bio, profile_image FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    // Fallback for demo purposes if DB is empty or user not found
    $user = [
        'full_name' => $_SESSION['user_name'] ?? 'Louis Barnett',
        'email' => $_SESSION['user_email'] ?? 'louis.barnett@example.com',
        'profile_image' => $_SESSION['user_profile_image'] ?? 'assets/images/faces/face5.jpg',
        'bio' => $_SESSION['user_bio'] ?? 'Lorem ipsum dolor sit amet...'
    ];
}
?>
<?php require_once __DIR__ . '/includes/header.php'; ?>

<div class="row">
    <div class="col-12">
        <?php include_once __DIR__ . '/../includes/messages.php'; ?>
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="border-bottom text-center pb-4">
                            <img src="../../<?php echo htmlspecialchars($user['profile_image']); ?>" alt="profile" class="img-lg rounded-circle mb-3"/>
                            <div class="mb-3">
                                <h3><?php echo htmlspecialchars($user['full_name']); ?></h3>
                                <div class="d-flex align-items-center justify-content-center">
                                    <h5 class="mb-0 mr-2 text-muted">Nigeria</h5>
                                </div>
                            </div>
                           
                        </div>
                        <div class="border-bottom py-4">
                            <p>Skills</p>
                            <div>
                                <label class="badge badge-outline-dark">Chalk</label>
                                <label class="badge badge-outline-dark">Hand lettering</label>
                                <label class="badge badge-outline-dark">Information Design</label>
                                <label class="badge badge-outline-dark">Graphic Design</label>
                                <label class="badge badge-outline-dark">Web Design</label>  
                            </div>                                                               
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h3>About Me</h3>
                            </div>
                            <div>
                                <a href="edit-profile.php" class="btn btn-primary btn-sm">Edit Profile</a>
                            </div>
                        </div>
                        <div class="mt-4 py-2">
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="info-tab" data-toggle="tab" href="#info" role="tab" aria-controls="info" aria-selected="true">Info</a>
                                </li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="info" role="tabpanel" aria-labelledby="info-tab">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label>Full Name</label>
                                            <p><?php echo htmlspecialchars($user['full_name']); ?></p>
                                        </div>
                                        <div class="col-md-6">
                                            <label>Email</label>
                                            <p><?php echo htmlspecialchars($user['email']); ?></p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label>Phone</label>
                                            <p>+1 123 456 7890</p>
                                        </div>
                                        <div class="col-md-6">
                                            <label>Location</label>
                                            <p>Canada</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>