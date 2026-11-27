<?php
include 'db.php';
$id = (int)$_GET['id'];
$error = "";

if (isset($_POST['update'])) {
  $name = trim($_POST['name']);
  $qty = $_POST['quantity'];
  $category = $_POST['category'];

  if ($name == "" || $category == "") {
    $error = "Name and category are required.";
  } elseif (!ctype_digit($qty)) {
    $error = "Quantity must be a whole number, zero or greater.";
  } else {
    try {
      $stmt = $conn->prepare("UPDATE supplies SET name=?, quantity=?, category=? WHERE id=?");
      $stmt->bind_param("sisi", $name, $qty, $category, $id);
      $stmt->execute();
      header("Location: index.php"); exit;
    } catch (mysqli_sql_exception $e) {
      $error = "Name must be text, not just numbers.";
    }
  }
}

$stmt = $conn->prepare("SELECT * FROM supplies WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
?>

<h2>Edit Supply</h2>
<p style="color:red"><?= $error ?></p>

<form method="post">
  <input name="name" value="<?= htmlspecialchars($row['name']) ?>" required pattern=".*[a-zA-Z].*" title="Name must contain letters, not just numbers">
  <input name="quantity" type="number" min="0" value="<?= $row['quantity'] ?>" required>
  <select name="category" required>
    <?php foreach (["Paper","Writing","Equipment","Other"] as $c): ?>
      <option <?= $row['category'] == $c ? "selected" : "" ?>><?= $c ?></option>
    <?php endforeach; ?>
  </select>
  <button name="update">Update</button>
</form>