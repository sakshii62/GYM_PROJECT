<?php

$conn = new mysqli("localhost","root","","gym");

$sql = "SELECT * FROM members";
$result = $conn->query($sql);

echo "<h2>Gym Members</h2>";

echo "<table border='1'>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Plan</th>
</tr>";

while($row = $result->fetch_assoc())
{
echo "<tr>
<td>".$row["id"]."</td>
<td>".$row["name"]."</td>
<td>".$row["email"]."</td>
<td>".$row["phone"]."</td>
<td>".$row["plan"]."</td>
</tr>";
}

echo "</table>";

?>