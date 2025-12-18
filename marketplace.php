<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$search = isset($_GET['search']) ? $_GET['search'] : '';
$sql = "SELECT * FROM products ORDER BY created_at DESC";

if ($search) {
    $searchTerm = "%" . $search . "%";
    $stmt = $conn->prepare("SELECT * FROM products WHERE name LIKE ? OR description LIKE ? ORDER BY created_at DESC");
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>NoteSquare - Marketplace</title>
  <link rel="stylesheet" href="style.css"/>
  
  <link rel="icon" type="image/x-icon" href="Images/favicon.jpg">
</head>
<body>

<?php include 'navigation.php'; ?>

  <div class="container">
    <h1>Marketplace</h1>

    <!-- Search Bar -->
    <div class="search-box">
      <form action="" method="GET">
          <input type="text" name="search" id="searchInput" placeholder="Search study materials..." value="<?php echo htmlspecialchars($search); ?>" />
          <button type="submit" class="btn-search">Search</button>
      </form>
    </div>

    <a href="upload_product.php" class="btn-upload">+ Upload New Product</a>

    <!-- Products Grid -->
    <div class="market-grid" id="marketGrid">
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="product-card">
                    <img src="<?php echo htmlspecialchars($row['image_path']); ?>" alt="Product Image" />
                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                    <p><?php echo htmlspecialchars($row['description']); ?></p>
                    <span class="price" style="display:block;">Rs.<?php echo htmlspecialchars($row['price']); ?></span>
                    <button class="btn" onclick="toggleDetails(this)">Details</button>
                    <div class='details'>
                        <p>Contact: <?php echo htmlspecialchars($row['contact_number']); ?></p>
                        <p>Address: <?php echo htmlspecialchars($row['address']); ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align: center; width: 100%; color: #fff;">No products found.</p>
        <?php endif; ?>
    </div>
  </div>

  <script>
    function toggleDetails(button){
      const card = button.closest(".product-card");
      const details = card.querySelector(".details");

      details.classList.toggle("show");
    }
  </script>

</body>
</html>