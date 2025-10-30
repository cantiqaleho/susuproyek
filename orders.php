<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "larizzz_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
  $delete_id = intval($_POST['delete_id']);
  $conn->query("DELETE FROM orders WHERE id = $delete_id");
  header("Location: " . $_SERVER['PHP_SELF']);
  exit;
}

$result = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
  <div class="container">
    <h1 class="mb-4">Orders</h1>

    <?php if ($result->num_rows > 0): ?>
      <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
          <tr>
            <th>#</th>
            <th>Name</th>
            <th>WhatsApp</th>
            <th>Address</th>
            <th>Delivery</th>
            <th>Total</th>
            <th>Cart Details</th>
            <th>Date</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= htmlspecialchars($row['nama']) ?></td>
              <td><?= htmlspecialchars($row['nomor']) ?></td>
              <td><?= htmlspecialchars($row['alamat']) ?></td>
              <td><?= htmlspecialchars($row['delivery']) ?></td>
              <td>
                <?php
                  $total = is_numeric($row['card_total']) ? number_format($row['card_total'], 0, ',', '.') : 'Invalid';
                  echo "Rp {$total}";
                ?>
              </td>
              <td>
                <?php
                
                  $cart = json_decode($row['cart_data'], true);
                  if ($cart) {
                    foreach ($cart as $c) {
                      $p = number_format($c['price'], 0, ',', '.');
                      echo "<div>{$c['qty']}× {$c['product']} </div>";
                    }
                  } else {
                    echo "<em>No data</em>";
                  }
                ?>
              </td>
              <td>
                
                10/30/2025 
                1:05 PM 
              
              <td><center>
                <form method="POST" onsubmit="return confirm('Delete this order?');">
                  <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                  <button type="submit" class="btn-delete">Remove</button><br><br>
                  <input type="checkbox" onchange="this.closest('tr').classList.toggle('table-success')" type="checkbox" style="transform: scale(1.5); margin: 4px;" title="Mark as Done"> Done</center>

              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <p>No orders found yet.</p>
    <?php endif; ?>
  </div>
</body>
</html>
<?php $conn->close(); ?>