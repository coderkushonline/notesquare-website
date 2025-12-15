<?php
session_start();
?>
<nav class="navigationbar">
    <div class="logo" onclick="document.location.href='index.php'">NoteSquare ✦</div>
    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="notes.php">Notes</a></li>
      <li><a href="marketplace.php">Marketplace</a></li>
      <li><a href="contact.php">Contact</a></li>

      <?php if (isset($_SESSION['user_id'])): ?>

          <!-- SHOW THESE ONLY IF LOGGED IN -->
          <li><a href="mybookmarks.php">My Bookmarks</a></li>
          <li><a href="logout.php" class="btn-auth">Logout</a></li>

      <?php else: ?>

          <!-- SHOW THESE ONLY IF NOT LOGGED IN -->
          <li><a href="login.php">Login</a></li>
          <li><a href="register.php" class="btn-auth">Sign Up</a></li>

      <?php endif; ?>

    </ul>
</nav>
