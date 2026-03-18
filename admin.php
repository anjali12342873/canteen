<?php
include("db.php");
$result = $conn->query("SELECT * FROM food");
?>

<h2>Stock Details</h2>

<table border="1">
<tr>
<th>Name</th>
<th>Stock</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['stock']; ?></td>
</tr>
<?php } ?>
</table>
