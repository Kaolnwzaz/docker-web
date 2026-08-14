<?php
  $conn = new mysqli(
      "db",
      "appuser",
      "apppassword",
      "shop_db"
  );
  
  if ($conn->connect_error) {
      die("Database connection failed");
  }
  
  $result = $conn->query(
      "SELECT id, name, price, stock FROM products"
  );
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Product List</title>
</head>
<body>
<h1>รายการสินค้า</h1>
<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>สินค้า</th>
    <th>ราคา</th>
    <th>จำนวน</th>
</tr>
<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
    <td> <?= $row["id"] ?> </td>
    <td> <?= htmlspecialchars($row["name"]) ?> </td>
    <td> <?= number_format($row["price"], 2) ?> </td>
    <td> <?= $row["stock"] ?> </td>
</tr>
<?php } ?>
</table>
</body>
</html>