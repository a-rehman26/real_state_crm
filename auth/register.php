<?php
// auth/register.php
include_once __DIR__ . '/../config/db.php';
session_start();

// If user is already logged in redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: ../dashboard.php');
    exit;
}

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // fetch and trim
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    // server-side validation
    if ($name === '' || $email === '' || $password === '') {
        $msg = "<p class='error'>All fields are required!</p>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = "<p class='error'>Invalid email format!</p>";
    } elseif (strlen($password) < 6) {
        $msg = "<p class='error'>Password must be at least 6 characters!</p>";
    } else {
        // escape inputs for SQL
        $name_esc = mysqli_real_escape_string($conn, $name);
        $email_esc = mysqli_real_escape_string($conn, $email);

        // check duplicate email
        $check_sql = "SELECT id FROM users WHERE email = '$email_esc' LIMIT 1";
        $check_res = mysqli_query($conn, $check_sql);
        if ($check_res && mysqli_num_rows($check_res) > 0) {
            $msg = "<p class='error'>Email already registered!</p>";
        } else {
            // hash password securely
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // role forced to client
            $role = 'client';

            $insert_sql = "INSERT INTO users (name, email, password, role) VALUES ('$name_esc', '$email_esc', '$password_hash', '$role')";
            if (mysqli_query($conn, $insert_sql)) {
                $msg = "<p class='success'>Account created successfully! <a href='login.php'>Login Now</a></p>";
                // optionally clear POST to avoid resubmit
                $_POST = array();
            } else {
                // log or show minimal error
                $msg = "<p class='error'>Database error: " . htmlspecialchars(mysqli_error($conn)) . "</p>";
            }
        }
        if ($check_res) {
            mysqli_free_result($check_res);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Register | Real Estate CRM</title>
    <link rel="stylesheet" href="../assets/css/auth.css">
    <style>
        /* validation border classes */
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
    </style>
</head>

<body>
    <div class="auth-container">
        <form id="registerForm" method="POST" class="auth-box" novalidate>
            <h2>Create Client Account</h2>
            <?= $msg ?>
            <input type="text" id="name" name="name" placeholder="Full Name" value="<?= isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>" required>
            <input type="email" id="email" name="email" placeholder="Email Address" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" required>
            <input type="password" id="password" name="password" placeholder="Password (min 6 chars)" required>
            <!-- role is fixed to client -->
            <input type="hidden" name="role" value="client">

            <button type="submit">Register</button>

            <p style="margin-top:12px; font-size:14px;">Already have an account? <a href="login.php">Login</a></p>
        </form>
    </div>

    <script>
        // front-end validation + border feedback
        (function() {
            const form = document.getElementById('registerForm');
            const nameField = document.getElementById('name');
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

            function clearStyles(el) {
                el.classList.remove('valid-border', 'error-border');
            }

            // validation checks
            function checkName() {
                if (nameField.value.trim() === '') {
                    setError(nameField);
                    return false;
                }
                setValid(nameField);
                return true;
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
                if (v.length < 6) {
                    setError(passField);
                    return false;
                }
                setValid(passField);
                return true;
            }

            // on blur events
            [nameField, emailField, passField].forEach(el => {
                el.addEventListener('blur', () => {
                    if (el === nameField) checkName();
                    if (el === emailField) checkEmail();
                    if (el === passField) checkPassword();
                });
                el.addEventListener('input', () => {
                    // live removal of error while typing
                    if (el.value.trim() === '') clearStyles(el);
                });
            });

            form.addEventListener('submit', (e) => {
                const valid = checkName() && checkEmail() && checkPassword();
                if (!valid) {
                    e.preventDefault();
                    alert('Please correct the highlighted fields before submitting.');
                }
            });
        })();
    </script>
</body>

</html>