<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>NoteSquare - Bookmarks</title>
  <link rel= "stylesheet" href="style.css" />
  
  <link rel="icon" type="image/x-icon" href="Images/favicon.jpg">
  <style>
    .remove-btn {
        padding: 10px 16px;
        border-radius: 10px;
        border: none;
        cursor: pointer;
        font-weight: 600;
        transition: 0.3s;
        background: crimson;
        color: #fff;
        backdrop-filter: blur(4px);
    }
  </style>
</head>
<body>

<?php include 'navigation.php'; ?>

  <div class="container">
    <h1>Your Bookmarks</h1>

    <!-- Search Bar -->
    <div class="search-box">
      <input type="text" id="searchInput" placeholder="Search bookmarks..." onkeyup="filterNotes()" />
    </div>

    <div id="bookmarkContainer" 
    style="display:flex; flex-wrap:wrap; gap:20px; justify-content:center; padding-bottom:40px;">
    </div>

  <script>
    function filterNotes(){
      const input = document.getElementById("searchInput").value.toLowerCase();
      const cards = document.querySelectorAll(".note-card");

      cards.forEach(card => {
        const title = card.getAttribute("data-title").toLowerCase();
        card.style.display = title.includes(input) ? "block" : "none";
      });
    }
    // Load bookmarks
    document.addEventListener("DOMContentLoaded", loadBookmarks);

    function loadBookmarks() {
        let container = document.getElementById("bookmarkContainer");
        let bookmarks = JSON.parse(localStorage.getItem("bookmarks")) || [];

        container.innerHTML = ""; // Clear old content

        if (bookmarks.length === 0) {
            container.innerHTML = "<p style='text-align:center; font-size:18px; color:white;'>No bookmarks yet.</p>";
            return;
        }

        bookmarks.forEach(b => {
            container.innerHTML += `
              <div class="note-card" data-title="${b.title} style="height:160px; width:100%;">
                <img src="${b.image}">
                <h3>${b.title}</h3>
                <button class="btn">View</button>
                <button class="remove-btn" onclick="removeBookmark('${b.title}')">Remove Bookmark</button>
              </div>
            `;
        });
    }

    // Remove Bookmark
    function removeBookmark(title) {
        let bookmarks = JSON.parse(localStorage.getItem("bookmarks")) || [];
        bookmarks = bookmarks.filter(b => b.title !== title);

        localStorage.setItem("bookmarks", JSON.stringify(bookmarks));

        loadBookmarks(); // refresh page display
    }
  </script>

</body>
</html>