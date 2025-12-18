<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>NoteSquare - Share Notes Easily</title>
  <link rel="stylesheet" href="style.css"/>

  <link rel="icon" type="image/x-icon" href="Images/favicon.jpg">
</head>
<body>

<?php include 'navigation.php'; ?>

  <!-- Hero Section -->
  <section class="hero">
    <h1>Welcome to NoteSquare</h1>
    <p>The best place for students to share notes and trade study materials. Your one-stop platform to share, explore, and trade high‑quality notes with students across the globe. Organized, efficient, and beautifully simple.</p>

    <!-- Cards Section -->
    <div class="cards">
      <div class="card">
        <h3>Notes</h3>
        <p>Browse and upload notes effortlessly.</p>
        <button onclick="document.location.href='notes.php'" class="btn">Go to Notes</button>
      </div>

      <div class="card">
        <h3>Chatbot</h3>
        <p>Ask any question.</p>
        <button onclick="document.location.href='upload_pdf.php'" class="btn">Go to Chatbot</button>
      </div>

      <div class="card">
        <h3>Marketplace</h3>
        <p>Get best stationery items.</p>
        <button onclick="document.location.href='marketplace.php'" class="btn">Go to Markteplace</button>
      </div>
    </div>
  </section>

</body>
</html>
