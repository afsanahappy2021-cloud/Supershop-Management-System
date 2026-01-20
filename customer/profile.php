<?php
require_once '../config/config.php';
requireCustomer();
require_once '../controllers/ProfileController.php';

$controller = new ProfileController();
$profile = $controller->viewProfile();
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'update_name') {
            $result = $controller->updateProfile();
            if ($result['success']) {
                $message = $result['message'];
                $profile = $controller->viewProfile();
            } else {
                $error = $result['message'];
            }
        } elseif ($_POST['action'] === 'change_pwd') {
            $result = $controller->changePassword();
            if ($result['success']) {
                $message = $result['message'];
            } else {
                $error = $result['message'];
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Supershop</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .profile-page { max-width: 600px; margin: 40px auto; padding: 20px; }
        .profile-section { background: #f9f9f9; padding: 20px; margin: 15px 0; border-radius: 5px; }
        .profile-info { background: #fff; padding: 15px; border: 1px solid #ddd; border-radius: 5px; margin-bottom: 15px; }
        .info-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #eee; }
        .info-row:last-child { border-bottom: none; }
        .label { font-weight: 600; color: #333; }
        .value { color: #666; }
        .form-group { margin: 15px 0; }
        label { display: block; font-weight: 600; margin-bottom: 5px; }
        input { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; box-sizing: border-box; }
        input:focus { outline: none; border-color: #007bff; }
        button { background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 14px; }
        button:hover { background: #0056b3; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        h2 { margin-top: 0; color: #333; font-size: 18px; }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">Supershop Management System</div>
            <nav>
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="products.php">Products</a></li>
                    <li><a href="cart.php">Cart</a></li>
                    <li><a href="orders.php">Orders</a></li>
                    <li><a href="profile.php" style="color: #007bff; font-weight: bold;">Profile</a></li>
                    <li><a href="../logout.php">Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <div class="profile-page">
            <h1>My Profile</h1>

            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <!-- View Profile -->
            <div class="profile-section">
                <h2>Account Information</h2>
                <div class="profile-info">
                    <div class="info-row">
                        <span class="label">Username:</span>
                        <span class="value"><?php echo htmlspecialchars($profile['username']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Name:</span>
                        <span class="value"><?php echo htmlspecialchars($profile['full_name']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Email:</span>
                        <span class="value"><?php echo htmlspecialchars($profile['email']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Member Since:</span>
                        <span class="value"><?php echo date('M d, Y', strtotime($profile['created_at'])); ?></span>
                    </div>
                </div>
            </div>

            <!-- Edit Name -->
            <div class="profile-section">
                <h2>Update Name</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="update_name">
                    <div class="form-group">
                        <label for="full_name">Full Name</label>
                        <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($profile['full_name']); ?>" required>
                    </div>
                    <button type="submit">Update Name</button>
                </form>
            </div>

            <!-- Change Password -->
            <div class="profile-section">
                <h2>Change Password</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="change_pwd">
                    <div class="form-group">
                        <label for="current_password">Current Password</label>
                        <input type="password" id="current_password" name="current_password" required>
                    </div>
                    <div class="form-group">
                        <label for="new_password">New Password</label>
                        <input type="password" id="new_password" name="new_password" required>
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" required>
                    </div>
                    <button type="submit">Change Password</button>
                </form>
            </div>

        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; 2026 Supershop Management System. All rights reserved.</p>
        </div>
    </footer>

    <script src="../assets/js/main.js"></script>
</body>
</html>
