<?php
// auth/login.php
include_once __DIR__ . '/../config/db.php';
session_start();

// Already logged in → redirect
if (isset($_SESSION['user_role'])) {
    switch ($_SESSION['user_role']) {
        case 'admin':
            header('Location: ../Modules/admin/dashboard.php');
            exit;
        case 'client':
            header('Location: ../Modules/client/dashboard.php');
            exit;
        case 'staff':
            header('Location: ../Modules/staff/dashboard.php');
            exit;
    }
}

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $msg = "<p class='error'>All fields are required!</p>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = "<p class='error'>Enter a valid email address!</p>";
    } else {
        $email_esc = mysqli_real_escape_string($conn, $email);
        $sql = "SELECT id, name, email, password, role FROM users WHERE email = '$email_esc' LIMIT 1";
        $res = mysqli_query($conn, $sql);

        if ($res && mysqli_num_rows($res) === 1) {
            $user = mysqli_fetch_assoc($res);
            $storedPass = $user['password'];

            $isValid = false;

            // ✅ Handle both password formats
            if (strlen($storedPass) === 32 && ctype_xdigit($storedPass)) {
                // old MD5 hash
                if ($storedPass === md5($password)) {
                    $isValid = true;
                }
            } else {
                // bcrypt / password_hash
                if (password_verify($password, $storedPass)) {
                    $isValid = true;
                }
            }

            if ($isValid) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];

                // Redirect by role
                switch ($user['role']) {
                    case 'admin':
                        header('Location: ../Modules/admin/dashboard.php');
                        break;
                    case 'client':
                        header('Location: ../Modules/client/dashboard.php');
                        break;
                    case 'staff':
                        header('Location: ../Modules/staff/dashboard.php');
                        break;
                    default:
                        header('Location: ../dashboard.php');
                }
                exit;
            } else {
                $msg = "<p class='error'>Invalid email or password!</p>";
            }
        } else {
            $msg = "<p class='error'>Invalid email or password!</p>";
        }

        if ($res) mysqli_free_result($res);
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Login | Real Estate CRM</title>
    <link rel="stylesheet" href="../assets/css/auth.css">
    <style>
        input.error-border,
        select.error-border {
            border: 2px solid #e74c3c !important;
            background: #fff6f6;
        }

        input.valid-border,
        select.valid-border {
            border: 2px solid #2ecc71 !important;
            background: #f6fffb;
        }

        .error {
            color: white;
            font-size: 14px;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <div class="auth-container">
        <form id="loginForm" method="POST" class="auth-box" novalidate>
            <h2>Sign In</h2>
            <?= $msg ?>
            <input type="email" id="email" name="email" placeholder="Email Address"
                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            <input type="password" id="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
            <p style="margin-top:12px; font-size:14px;">
                Don't have an account? <a href="register.php">Register</a>
            </p>
        </form>
    </div>

    <script>
        (function() {
            const form = document.getElementById('loginForm');
            const emailField = document.getElementById('email');
            const passField = document.getElementById('password');

            function setValid(el) {
                el.classList.remove('error-border');
                el.classList.add('valid-border');
            }

            function setError(el) {
                el.classList.remove('valid-border');
                el.classList.add('error-border');
            }

            function checkEmail() {
                const v = emailField.value.trim();
                const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (v === '' || !re.test(v)) {
                    setError(emailField);
                    return false;
                }
                setValid(emailField);
                return true;
            }

            function checkPassword() {
                const v = passField.value;
                if (v.length === 0) {
                    setError(passField);
                    return false;
                }
                setValid(passField);
                return true;
            }

            emailField.addEventListener('blur', checkEmail);
            passField.addEventListener('blur', checkPassword);

            form.addEventListener('submit', (e) => {
                if (!(checkEmail() && checkPassword())) {
                    e.preventDefault();
                    alert('Please correct fields before submitting.');
                }
            });
        })();
    </script>
</body>

</html>