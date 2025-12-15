<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>NoteSquare - Marketplace</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

<?php 
include 'navigation.php';
include 'config.php';

$search = $_GET['search'] ?? '';

$sql = "SELECT * FROM notes 
        WHERE title LIKE '%$search%' 
        ORDER BY created_at DESC";

$result = mysqli_query($conn, $sql);
?>

  <div class="container">
    <h1>Marketplace</h1>

    <!-- Search Bar -->
    <form class="search-box" method='GET'>
      <input type="text" id="searchInput" placeholder="Search study materials..." onkeyup="filterProducts()" />
    </form>

    <!-- Products Grid -->
    <div class="market-grid" id="marketGrid">
    <?php while($note = mysqli_fetch_assoc($result)): ?>
      <div class="product-card">
        <h3><?= htmlspecialchars($note['title']) ?></h3>
        <p><?= htmlspecialchars($note['description']) ?></p>

        <a href="<?= $note['file_path'] ?>" target="_blank">
          <button class="btn">View Note</button>
        </a>

        <button class="btn" onclick="bookmarkNote(<?= $note['id'] ?>)">
          ⭐ Bookmark
        </button>
      </div>
    <?php endwhile; ?>
    </div>
  </div>

  <script>
    function filterProducts(){
      let input = document.getElementById("searchInput").value.toLowerCase();
      let cards = document.querySelectorAll(".product-card");

      cards.forEach(card => {
        let title = card.querySelector('h3').textContent.toLowerCase();
        
        card.style.display = title.includes(input) ? "block" : "none";
      });
    }
  </script>

</body>
</html>