<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$search = isset($_GET['search']) ? $_GET['search'] : '';
$sql = "SELECT * FROM notes ORDER BY created_at DESC";

if ($search) {
    $searchTerm = "%" . $search . "%";
    $stmt = $conn->prepare("SELECT * FROM notes WHERE title LIKE ? OR subject LIKE ? ORDER BY created_at DESC");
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
  <title>NoteSquare - Notes</title>
  <link rel= "stylesheet" href="style.css" />
  
  <link rel="icon" type="image/x-icon" href="Images/favicon.jpg">
   <style>
        .bookmark-btn {
            padding: 10px 16px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
            background: rgba(255,255,255,0.3);
            color: #fff;
            backdrop-filter: blur(4px);
        }
        .bookmarked {
            color: gold;
        }
    </style>
</head>
<body>

<?php include 'navigation.php'; ?>

  <div class="container">
    <h1>All Notes</h1>

    <!-- Search Bar -->
    <div class="search-box">
      <form action="" method="GET">
          <input type="text" name="search" id="searchInput" placeholder="Search notes..." value="<?php echo htmlspecialchars($search); ?>" />
          <button type="submit" class="btn-search">Search</button>
      </form>
    </div>

    <a href="upload_note.php" class="btn-upload">+ Upload New Note</a>

    <!-- Notes Grid -->
    <div class="notes-grid" id="notesGrid">
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="note-card">
                    <?php 
                        $imagePath = !empty($row['cover_image']) ? htmlspecialchars($row['cover_image']) : 'Images/default_note.jpg';
                    ?>
                    <img src="<?php echo $imagePath; ?>" alt="Cover Image" />
                    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                    <p><?php echo htmlspecialchars($row['description']); ?></p>
                    <div class="note-actions">
                        <a href="<?php echo htmlspecialchars($row['file_path']); ?>" download class="btn-download">Download</a>
                        <span class="verified-badge" title="Verified Note">✔</span>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align: center; width: 100%; color: #fff;">No notes found.</p>
        <?php endif; ?>
    </div>
  </div>

</body>
</html>