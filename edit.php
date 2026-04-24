<?php
// 1. เชื่อมต่อฐานข้อมูล
$conn = new mysqli("localhost", "root", "", "student_db2");

// 2. ส่วนของการดึงข้อมูลเก่ามาโชว์ในฟอร์ม
if (isset($_GET['ID'])) {
    $id = $_GET['ID'];
    $res = $conn->query("SELECT * FROM student WHERE id = $ID");
    $data = $res->fetch_assoc();
}

// 3. ส่วนของการบันทึกข้อมูลเมื่อมีการกดปุ่ม Save
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id    = $_POST['ID'];
    $name  = $_POST['NAME'];
    $email = $_POST['EMAIL'];
    $phone = $_POST['PHONE'];

    $sql = "UPDATE student SET name='$NAME', email='$EMAIL', phone='$PHONE' WHERE id=$ID";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: list2.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <style>
        body { font-family: Arial; margin: 40px; line-height: 1.6; }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; }
        input { width: 300px; padding: 8px; border: 1px solid #ccc; }
        .btn-save { background: #28a745; color: white; padding: 10px 20px; border: none; cursor: pointer; }
        .btn-cancel { color: #666; text-decoration: none; margin-left: 10px; }
    </style>
</head>
<body>

<h2>✏️ Edit Student Information</h2>

<form method="post">
    <input type="hidden" name="ID" value="<?= $data['ID'] ?>">

    <div class="form-group">
        <label>NAME:</label>
        <input type="text" name="NAME" value="<?= htmlspecialchars($data['NAME']) ?>" required>
    </div>

    <div class="form-group">
        <label>EMAIL:</label>
        <input type="email" name="EMAIL" value="<?= htmlspecialchars($data['EMAIL']) ?>">
    </div>

    <div class="form-group">
        <label>PHONE:</label>
        <input type="text" name="PHONE" value="<?= htmlspecialchars($data['PHONE']) ?>">
    </div>

    <button type="submit" class="btn-save">Save Changes</button>
    <a href="list2.php" class="btn-cancel">Cancel</a>
</form>

</body>
</html>