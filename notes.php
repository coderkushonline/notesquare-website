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
      <input type="text" id="searchInput" placeholder="Search notes..." onkeyup="filterNotes()" />
    </div>

    <!-- Notes Grid -->
    <div class="notes-grid" id="notesGrid">
     
    </div>
  </div>

  <script>
    function filterNotes(){
      const input = document.getElementById("searchInput").value.toLowerCase();
      const cards = document.querySelectorAll(".note-card");

      cards.forEach(card => {
        const title = card.querySelector("h3").innerHTML.toLowerCase();
        card.style.display = title.includes(input) ? "block" : "none";
      });
    }
   
    
    function addNotes(title, description, imagepath, filepath){
      let card = `
      <div class="note-card">
        <img src="${imagepath}" />
        <h3>${title}</h3>
        <p>${description}</p>
        <div class="note-actions">
          <a  href="${filepath}" download><button class="btn">Download</button></a>
          <button class="bookmark-btn" onclick="">★ Verified</button>
        </div>
      </div>
      `
      let parent = document.getElementById("notesGrid");
      parent.insertAdjacentHTML('beforeend', card);
    }

    addNotes("Physics", "Complete Physics notes for Grade 12", "Images/physics.jpeg", "notes/paper.pdf");

    addNotes("Chemistry", "Organic, Inorganic & Physical Chemistry notes", "Images/chemistry.jpg", "notes/chemistry.pdf");

    addNotes("Mathematics", "Algebra, Calculus and Trigonometry notes", "Images/maths.jpg", "notes/mathsreport12.pdf");

    addNotes("Biology", "Detailed Biology notes with diagrams", "Images/Biology.webp", "notes/paper.pdf");

    addNotes("Computer Science", "Programming fundamentals and theory notes", "Images/book.jpg", "notes/github.pdf");

    addNotes("Physics Numericals", "Solved physics numerical problems", "Images/physics.jpeg", "notes/paper.pdf");

    addNotes("Chemistry Numericals", "Solved chemistry numerical problems", "Images/chemistry.jpg", "notes/chemistry.pdf");

    addNotes("Math Practice", "Important math practice questions", "Images/maths.jpg", "notes/mathreport12.pdf");

    addNotes("Biology Practical", "Biology practical experiment notes", "Images/Biology.webp", "notes/english.pdf");

    addNotes("CS Exam Notes", "Quick revision notes for CS exams", "Images/book.jpg", "notes/english.pdf");

  </script>

</body>
</html>