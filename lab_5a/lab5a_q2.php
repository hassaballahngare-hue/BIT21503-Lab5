<?php
$students = [
 ['name'=>'Alice', 'program'=>'BIP', 'age'=>21],
 ['name'=>'Bob',   'program'=>'BIS', 'age'=>20],
 ['name'=>'Raju',  'program'=>'BIT', 'age'=>22],
 ['name'=>'Mei Ling', 'program'=>'BIM', 'age'=>23]
];
?>
<table border="1">
<tr><th>Name</th><th>Program</th><th>Age</th></tr>
<?php foreach ($students as $student) { ?>
<tr>
 <td><?= $student['name'] ?></td>
 <td><?= $student['program'] ?></td>
 <td><?= $student['age'] ?></td>
</tr>
<?php } ?>
</table>
