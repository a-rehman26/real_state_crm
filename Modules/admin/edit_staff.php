<?php
include('../../config/db.php');
$id = $_GET['id'];
$res = mysqli_query($conn, "SELECT * FROM staff WHERE id='$id'");
$row = mysqli_fetch_assoc($res);

if (isset($_POST['update_staff'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $cnic = $_POST['cnic'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $role = $_POST['role'];

    // photo optional
    $photo = $row['photo'];
    if (!empty($_FILES['photo']['name'])) {
        $photo = $_FILES['photo']['name'];
        move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/" . $photo);
    }

    // ✅ Backend validation too
    if (strlen($cnic) != 11 || strlen($phone) != 11) {
        echo "<script>alert('❌ CNIC and Phone must be exactly 11 digits');</script>";
    } else {
        mysqli_query($conn, "UPDATE staff SET name='$name', age='$age', cnic='$cnic', email='$email', phone='$phone', role='$role', photo='$photo' WHERE id='$id'");
        mysqli_query($conn, "UPDATE users SET name='$name', email='$email', role='$role' WHERE id='{$row['user_id']}'");

        echo "<script>alert('✅ Staff Updated Successfully!');window.location='staff.php';</script>";
    }
}
?>

<form method="POST" enctype="multipart/form-data" class="edit-form glass" onsubmit="return validateForm()">
    <input type="text" name="name" value="<?= $row['name'] ?>" required>
    <input type="number" name="age" value="<?= $row['age'] ?>" required>

    <input type="text" name="cnic" id="cnic" value="<?= $row['cnic'] ?>"
        maxlength="13" required placeholder="Enter 11-digit CNIC"
        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,13)">

    <input type="email" name="email" value="<?= $row['email'] ?>" required>

    <input type="text" name="phone" id="phone" value="<?= $row['phone'] ?>"
        maxlength="11" required placeholder="Enter 11-digit Phone"
        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,11)">

    <input type="text" name="role" value="<?= $row['role'] ?>" required>
    <input type="file" name="photo">
    <button name="update_staff" class="btn-primary">Update</button>
</form>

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