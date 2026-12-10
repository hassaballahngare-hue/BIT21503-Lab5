<h2>Student Information Form</h2>
<form method="post">
 Name: <input name="name" required><br>
 Matric: <input name="matric" required><br>
 Programme: <input name="programme" required><br>
 <button type="submit">Submit</button>
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 $name      = $_POST['name'];
 $matric    = $_POST['matric'];
 $programme = $_POST['programme'];
 echo '<h3>Student Details</h3>';
 echo 'Name: ' . htmlspecialchars($name) . '<br>';
 echo 'Matric: ' . htmlspecialchars($matric) . '<br>';
 echo 'Programme: ' . htmlspecialchars($programme);
}
?>
