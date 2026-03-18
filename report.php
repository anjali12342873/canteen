<?php
include("db.php");

$sql = "SELECT f.name, SUM(o.qty) as total_sold
        FROM orders o
        JOIN food f ON o.food_id = f.id
        GROUP BY o.food_id";

$result = $conn->query($sql);
?>

<h2>Sales Report</h2>

<table border="1">
<tr>
<th>Food</th>
<th>Total Sold</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>
<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['total_sold']; ?></td>
</tr>
<?php } ?>
</table>
