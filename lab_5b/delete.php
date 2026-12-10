<?php
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 $stmt = $conn->prepare('DELETE FROM students WHERE matric=?');
 $stmt->bind_param('s', $_POST['matric']);
 $stmt->execute();
 header('Location: index.php');
 exit;
}
// Optional challenge: prefill the matric number from the per-row link
$matric = htmlspecialchars($_GET['matric'] ?? '');
?>
<h2>Delete Student</h2>
<form method="post" onsubmit="return confirm('Delete this student?')">
 Matric: <input name="matric" value="<?= $matric ?>" required><br>
 <button>Delete</button>
</form>
<a href="index.php">Cancel</a>
