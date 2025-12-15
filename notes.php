<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>NoteSquare - Notes</title>
  <link rel= "stylesheet" href="style.css" />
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
    <h1>All Notes</h1>

    <!-- Search Bar -->
    <form class="search-box" method='GET'>
      <input type="text" id="searchInput" placeholder="Search notes..." onkeyup="filterNotes()" />
      </form>

    <!-- Notes Grid -->
    <div class="notes-grid" id="notesGrid">
      <div class="note-card" data-title="Biology Diagrams">
        <img src="Images/Biology.webp" />
        <h3>Biology Diagrams</h3>
        <p>Detailed labeled diagrams for class 11–12.</p>
        <div class="note-actions">
          <button class="btn">View</button>
          <button class="bookmark-btn" onclick="toggleBookmark(this, 'Biology Diagrams', 'Images/Biology.webp')">★ Bookmark</button>
        </div>
      </div>

      <div class="note-card" data-title="Physics Formulas">
        <img src="Images/physics.jpeg" />
        <h3>Physics Formulas</h3>
        <p>Complete formula sheet for quick revision.</p>
        <div class="note-actions">
          <button class="btn">View</button>
          <button class="bookmark-btn" onclick="toggleBookmark(this, 'Physics Formulas', 'Images/physics.jpeg')">★ Bookmark</button>
        </div>
      </div>

      <div class="note-card" data-title="Chemistry Notes">
        <img src="Images/chemistry.jpg" />
        <h3>Chemistry Notes</h3>
        <p>Concept explanations with examples.</p>
        <div class="note-actions">
          <button class="btn">View</button>
          <button class="bookmark-btn" onclick="toggleBookmark(this, 'Chemistry Notes', 'Images/chemistry.jpg')">★ Bookmark</button>
        </div>
      </div>

      <div class="note-card" data-title="Math Solutions">
        <img src="Images/maths.jpg" />
        <h3>Math Solutions</h3>
        <p>Step-by-step solutions for important chapters.</p>
        <div class="note-actions">
          <button class="btn">View</button>
          <button class="bookmark-btn" onclick="toggleBookmark(this, 'Math Solutions', 'Images/maths.jpg')">★ Bookmark</button>
        </div>
      </div>
    </div>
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
    // Load bookmark state on page load
    document.addEventListener("DOMContentLoaded", () => {
        const bookmarks = JSON.parse(localStorage.getItem("bookmarks")) || [];

        document.querySelectorAll(".note-card").forEach(card => {
            let title = card.querySelector("h3").innerText;

            if (bookmarks.some(b => b.title === title)) {
                card.querySelector(".bookmark-btn").classList.add("bookmarked");
            }
        });
    });

    // Toggle bookmark
    function toggleBookmark(btn, title, image) {
        let bookmarks = JSON.parse(localStorage.getItem("bookmarks")) || [];

        // Check if bookmarked
        let exists = bookmarks.find(b => b.title === title);

        if (exists) {
            // remove
            bookmarks = bookmarks.filter(b => b.title !== title);
            btn.classList.remove("bookmarked");
        } else {
            bookmarks.push({ title, image });
            btn.classList.add("bookmarked");
        }

        localStorage.setItem("bookmarks", JSON.stringify(bookmarks));
    }
  </script>

</body>
</html>