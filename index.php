<?php
include 'db.php';
$error = "";

if (isset($_POST['save'])) {
  $name = trim($_POST['name']);
  $qty = $_POST['quantity'];
  $category = $_POST['category'];

  if ($name == "" || $category == "") {
    $error = "Name and category are required.";
  } elseif (!ctype_digit($qty)) {
    $error = "Quantity must be a whole number, zero or greater.";
  } else {
    try {
      $stmt = $conn->prepare("INSERT INTO supplies (name, quantity, category) VALUES (?, ?, ?)");
      $stmt->bind_param("sis", $name, $qty, $category);
      $stmt->execute();
    } catch (mysqli_sql_exception $e) {
      $error = "Name must be text, not just numbers.";
    }
  }
}

if (isset($_GET['delete'])) {
  $stmt = $conn->prepare("DELETE FROM supplies WHERE id = ?");
  $stmt->bind_param("i", $_GET['delete']);
  $stmt->execute();
}

$result = $conn->query("SELECT * FROM supplies ORDER BY id DESC");
?>

<h2>Office Supplies Manager</h2>
<p style="color:red"><?= $error ?></p>

<form method="post">
  <input name="name" placeholder="Name" required pattern=".*[a-zA-Z].*" title="Name must contain letters, not just numbers">
  <input name="quantity" type="number" min="0" placeholder="Quantity" required>
  <select name="category" required>
    <option value="">-- Category --</option>
    <option>Paper</option>
    <option>Writing</option>
    <option>Equipment</option>
    <option>Other</option>
  </select>
  <button name="save">Save</button>
</form>

<table border="1">
<tr><th>ID</th><th>Name</th><th>Quantity</th><th>Category</th><th>Stock</th><th>Action</th></tr>
<?php while ($row = $result->fetch_assoc()): ?>
<tr>
  <td><?= $row['id'] ?></td>
  <td><?= htmlspecialchars($row['name']) ?></td>
  <td><?= $row['quantity'] ?></td>
  <td><?= htmlspecialchars($row['category']) ?></td>
  <td><?= $row['quantity'] <= 5 ? "<b style='color:red'>LOW</b>" : "OK" ?></td>
  <td><a href="edit.php?id=<?= $row['id'] ?>">Edit</a>
      <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete?')">Delete</a></td>
</tr>
<?php endwhile; ?>
</table>