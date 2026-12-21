<?php
/**
 * Admin Login Page
 *
 * Handles user authentication, session management, and security features
 * like brute-force protection and CSRF prevention.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(0, '/', '', isset($_SERVER['HTTPS']), true);
    session_start();
}
require_once __DIR__ . '/includes/db.php';

// If the user is already logged in, redirect them to the dashboard in the App folder.
if (isset($_SESSION['user_id'])) {
    header('Location: App/index.php');
    exit();
}

// In a production environment, it's best to disable error display for security.
ini_set('display_errors', 0);
error_reporting(0);

// --- CSRF Protection ---
if (empty($_SESSION['csrf_token'])) {
    try {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    } catch (Exception $e) {
        $_SESSION['csrf_token'] = md5(uniqid((string) rand(), true));
    }
}
$csrf_token = $_SESSION['csrf_token'];

$error_message = '';
const MAX_LOGIN_ATTEMPTS = 5;
const LOCKOUT_TIME = 300; // 5 minutes

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // --- CSRF Token Validation ---
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error_message = "Invalid request. Please try again.";
    }
    // --- Brute-force Mitigation ---
    elseif (isset($_SESSION['login_lockout']) && $_SESSION['login_lockout'] > time()) {
        $remaining_time = $_SESSION['login_lockout'] - time();
        $error_message = "Too many failed login attempts. Please try again in {$remaining_time} seconds.";
    } else {
        unset($_SESSION['login_lockout']);
        if (!isset($_SESSION['login_attempts'])) {
            $_SESSION['login_attempts'] = 0;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error_message = "Invalid email format.";
        } elseif (empty($password)) {
            $error_message = "Password is required.";
        } else {
            $stmt = $conn->prepare("SELECT id, full_name, password, role FROM users WHERE email = ? AND status = 'active' LIMIT 1");
            if ($stmt) {
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows === 1) {
                    $user = $result->fetch_assoc();
                    if (password_verify($password, $user['password'])) {
                        unset($_SESSION['login_attempts'], $_SESSION['login_lockout']);
                        session_regenerate_id(true);
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['user_fullname'] = $user['full_name'];
                        $_SESSION['user_role'] = $user['role'];
                        $_SESSION['last_activity'] = time();
                        $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT']; // For session hijacking protection
                        header('Location: App/index.php');
                        exit();
                    }
                }

                $_SESSION['login_attempts']++;
                if ($_SESSION['login_attempts'] >= MAX_LOGIN_ATTEMPTS) {
                    $_SESSION['login_lockout'] = time() + LOCKOUT_TIME;
                    $error_message = "Too many failed login attempts. Please try again in 5 minutes.";
                } else {
                    $error_message = "Invalid email or password.";
                }
                $stmt->close();
            } else {
                error_log("Database prepare statement failed: " . $conn->error);
                $error_message = "A server error occurred. Please try again later.";
            }
        }
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login - Kano Archive</title>
  <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicon.png">
  <link rel="stylesheet" href="assets/css/styles.min.css" />
</head>


<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <div
      class="position-relative overflow-hidden radial-gradient min-vh-100 d-flex align-items-center justify-content-center">
      <div class="d-flex align-items-center justify-content-center w-100">
        <div class="row justify-content-center w-100">
          <div class="col-md-8 col-lg-6 col-xxl-3">
            <div class="card mb-0">
              <div class="card-body">
                <a href="index.php" class="text-nowrap logo-img text-center d-block py-3 w-100">
                  <img src="assets/images/logos/logo.jpg" width="180" alt="">
                </a>
                <p class="text-center">Kano Archive Admin Panel</p>
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" novalidate>
                  <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token, ENT_QUOTES, 'UTF-8'); ?>">
                  
                  <?php if (isset($_SESSION['status_message'])): ?>
                      <div class="alert alert-success" role="alert"><?php echo htmlspecialchars($_SESSION['status_message'], ENT_QUOTES, 'UTF-8'); unset($_SESSION['status_message']); ?></div>
                  <?php endif; ?>
                  <?php if ($error_message): ?>
                      <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8'); ?></div>
                  <?php endif; ?>

                  <div class="mb-3">
                    <label for="emailInput" class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control" id="emailInput" required autocomplete="email">
                  </div>
                  <div class="mb-4">
                    <label for="passwordInput" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" id="passwordInput" required autocomplete="current-password">
                  </div>
                  <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check">
                      <input class="form-check-input primary" type="checkbox" value="" id="flexCheckChecked" checked>
                      <label class="form-check-label text-dark" for="flexCheckChecked">
                        Remember this Device
                      </label>
                    </div>
                    <a class="text-primary fw-bold" href="forgot-password.php">Forgot Password?</a>
                  </div>
                  <div class="row">
                    <div class="col-6">
                      <button type="submit" class="btn btn-primary w-100 py-8 fs-4 mb-4 rounded-2">Sign In</button>
                    </div>
                    <div class="col-6">
                      <button type="reset" class="btn btn-outline-danger w-100 py-8 fs-4 mb-4 rounded-2">Cancel</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
    <!-- End Body Wrapper -->

    <script src="assets/libs/jquery/dist/jquery.min.js"></script>
    
    <script src="assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>