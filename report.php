<?php
$dailySales = [
  "Chicken Pulao" => 450,
  "Zinger Burger" => 200,
  "Fries" => 150
];
?>

<!DOCTYPE html>
<html>
<head>
  <title>Sales Report</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>End of Day Sales Report</h2>

<table class="table table-dark">
  <thead>
    <tr>
      <th>Food Item</th>
      <th>Quantity Sold</th>
    </tr>
  </thead>
  <tbody>

    <?php
    foreach ($dailySales as $item => $quantity) {
        echo "<tr>";
        echo "<td>$item</td>";
        echo "<td>$quantity</td>";
        echo "</tr>";
    }
    ?>

  </tbody>
</table>

</body>
</html>