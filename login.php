<?php
include 'includes/security.php';
include 'includes/db.php';

$selectedRole = 'user'; // default view role

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_validate()) {
        $error = 'Invalid request. Please refresh and try again.';
    } else {
        $email = post_string('email', 100);
        $password = (string) ($_POST['password'] ?? '');
        $selectedRole = post_string('role', 10);
        if (!valid_role($selectedRole)) {
            $selectedRole = 'user';
        }

        if (!valid_email($email) || $password === '') {
            $error = 'Please provide valid login details.';
        } else {
            $stmt = $conn->prepare("SELECT id, password, role FROM users WHERE email = ?");
            if ($stmt) {
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $stmt->store_result();

                if ($stmt->num_rows === 1) {
                    $stmt->bind_result($user_id, $hashed_password, $role);
                    $stmt->fetch();

                    if (password_verify($password, $hashed_password) && $role === $selectedRole) {
                        session_regenerate_id(true);
                        $_SESSION['user_id'] = $user_id;
                        $_SESSION['role'] = $role;

                        if ($role === 'admin') {
                            if (file_exists(__DIR__ . '/admin/dashboard.php')) {
                                header("Location: admin/dashboard.php");
                            } else {
                                header("Location: users.php");
                            }
                        } else {
                            header("Location: users.php");
                        }
                        exit();
                    } else {
                        $error = 'Invalid email, password, or role selection.';
                    }

                    $stmt->close();
                } else {
                    $error = 'Invalid email, password, or role selection.';
                }
            } else {
                $error = 'Unable to process login right now. Please try again.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - DJ Management</title>
    <style>
        @import url('ui.css');

        body {
            margin: 0;
            font-family: 'Space Grotesk', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background:
                linear-gradient(120deg, rgba(4, 14, 24, 0.74), rgba(6, 15, 24, 0.42)),
                url('https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1600&q=80') no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
        }

        .login-container {
            background-color: rgba(9, 19, 30, 0.84);
            padding: 40px;
            border-radius: 15px;
            box-shadow: var(--shadow);
            border: 1px solid var(--stroke);
            width: 350px;
            text-align: center;
        }

        .role-toggle {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }

        .role-btn {
            flex: 1;
            padding: 10px;
            border: none;
            cursor: pointer;
            font-weight: bold;
            border-radius: 8px 8px 0 0;
            background-color: #263549;
            color: var(--text-soft);
            transition: 0.3s ease;
        }

        .role-btn.active {
            background: linear-gradient(90deg, var(--accent), #14c6ef);
            color: #06232a;
        }

        input[type="email"],
        input[type="password"] {
            width: 90%;
            padding: 12px;
            margin: 10px 0;
            border: none;
            border-radius: 8px;
            outline: none;
        }

        button[type="submit"] {
            padding: 12px 25px;
            background: linear-gradient(90deg, var(--accent), #14c6ef);
            border: none;
            border-radius: 8px;
            color: #06232a;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button[type="submit"]:hover {
            filter: brightness(1.05);
        }

        .error {
            color: #ff4c4c;
            margin-top: 10px;
        }

        .hidden {
            display: none;
        }

        ::placeholder {
            color: #999;
        }
    </style>

    <script>
        function setRole(role) {
            document.getElementById('role').value = role;
            document.getElementById('userBtn').classList.remove('active');
            document.getElementById('adminBtn').classList.remove('active');
            document.getElementById(role + 'Btn').classList.add('active');
        }
    </script>
</head>
<body>
    <div class="login-container">
        <h2>Login</h2>

        <div class="role-toggle">
            <button type="button" id="userBtn" class="role-btn <?php echo $selectedRole === 'user' ? 'active' : ''; ?>" onclick="setRole('user')">User</button>
            <button type="button" id="adminBtn" class="role-btn <?php echo $selectedRole === 'admin' ? 'active' : ''; ?>" onclick="setRole('admin')">Admin</button>
        </div>

        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
            <input type="hidden" name="role" id="role" value="<?php echo $selectedRole; ?>">
            <input type="email" name="email" placeholder="Email" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit">Login</button>
        </form>

        <?php if (isset($error)) echo "<p class='error'>" . e($error) . "</p>"; ?>
    </div>

    <script>
        // Default selected role on page load
        window.onload = function() {
            setRole('<?php echo $selectedRole; ?>');
        }
    </script>
</body>
</html>

