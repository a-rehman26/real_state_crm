<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../index.php");
    exit;
}
include('./includes/header.php');
include('./includes/sidebar.php');
include('../../config/db.php');
?>

<main class="main-content">
    <h1 class="page-title"><i class="fa-solid fa-users-gear"></i> Manage Staff</h1>

    <?php
    if (isset($_SESSION['msg'])) {
        echo "<div class='alert glass {$_SESSION['msg_type']}'>{$_SESSION['msg']}</div>";
        unset($_SESSION['msg'], $_SESSION['msg_type']);
    }
    ?>

    <section class="form-section glass">
        <h2>Add New Staff</h2>
        <form method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
            <div class="form-grid">
                <input type="text" name="name" placeholder="Full Name" required>
                <input type="number" name="age" placeholder="Age" required>

                <input type="text" name="cnic" id="cnic" placeholder="CNIC (11 digits)" required
                    maxlength="13" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,13)">

                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>

                <input type="text" name="phone" id="phone" placeholder="Phone (11 digits)" required
                    maxlength="11" oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,11)">

                <input type="file" name="photo" accept="image/*" required>
                <button type="submit" name="add_staff" class="btn-primary">Add Staff</button>
            </div>
        </form>
    </section>

    <?php
    if (isset($_POST['add_staff'])) {
        error_reporting(E_ALL);
        ini_set('display_errors', 1);

        if (!$conn) {
            die("<p style='color:red'>Database not connected properly.</p>");
        }

        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $age = $_POST['age'];
        $cnic = mysqli_real_escape_string($conn, $_POST['cnic']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $role = "staff";
        $phone = mysqli_real_escape_string($conn, $_POST['phone']);

        // ✅ Backend CNIC/Phone validation
        if (strlen($cnic) != 13 || strlen($phone) != 11) {
            $_SESSION['msg'] = "❌ CNIC and Phone must be exactly 11 digits!";
            $_SESSION['msg_type'] = "error";
            header("Location: staff.php");
            exit;
        }

        // Upload photo
        $photo = $_FILES['photo']['name'];
        $target = "uploads/" . basename($photo);
        if (!is_dir("uploads")) mkdir("uploads");
        move_uploaded_file($_FILES['photo']['tmp_name'], $target);

        mysqli_begin_transaction($conn);
        try {
            $userQuery = "INSERT INTO users (name, email, password, role)
                          VALUES ('$name','$email','$password','$role')";
            if (!mysqli_query($conn, $userQuery)) {
                throw new Exception("❌ USERS Insert Error: " . mysqli_error($conn));
            }

            $user_id = mysqli_insert_id($conn);

            $staffQuery = "INSERT INTO staff (user_id, name, age, cnic, email, phone, role, photo)
                           VALUES ('$user_id','$name','$age','$cnic','$email','$phone','$role','$photo')";
            if (!mysqli_query($conn, $staffQuery)) {
                throw new Exception("❌ STAFF Insert Error: " . mysqli_error($conn));
            }

            mysqli_commit($conn);
            $_SESSION['msg'] = "✅ Staff Added Successfully!";
            $_SESSION['msg_type'] = "success";
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $_SESSION['msg'] = $e->getMessage();
            $_SESSION['msg_type'] = "error";
        }
        header("Location: staff.php");
        exit;
    }
    ?>

    <section class="table-section glass">
        <h2>Staff List</h2>
        <table class="styled-table">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Age</th>
                    <th>CNIC</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $res = mysqli_query($conn, "SELECT * FROM staff ORDER BY id DESC");
                if (mysqli_num_rows($res) > 0) {
                    while ($row = mysqli_fetch_assoc($res)) {
                        echo "
                        <tr>
                            <td><img src='uploads/{$row['photo']}' width='50' height='50' class='round-img'></td>
                            <td>{$row['name']}</td>
                            <td>{$row['age']}</td>
                            <td>{$row['cnic']}</td>
                            <td>{$row['email']}</td>
                            <td>{$row['phone']}</td>
                            <td>{$row['role']}</td>
                            <td>
                                <a href='edit_staff.php?id={$row['id']}' class='btn-edit'>Edit</a>
                                <a href='delete_staff.php?id={$row['id']}' class='btn-delete' onclick=\"return confirm('Are you sure?')\">Delete</a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='8'>No staff found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </section>
</main>

<script>
    function validateForm() {
        const cnic = document.getElementById("cnic").value.trim();
        const phone = document.getElementById("phone").value.trim();

        if (cnic.length !== 13 || phone.length !== 11) {
            alert("❌ CNIC and Phone must be exactly 11 digits!");
            return false;
        }
        return true;
    }
</script>

</body>

</html>