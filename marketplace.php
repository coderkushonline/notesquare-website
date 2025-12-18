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
      <input type="text" id="searchInput" placeholder="Search study materials..." onkeyup="filterProducts()" />
    </div>

    <!-- Products Grid -->
    <div class="market-grid" id="marketGrid">
    </div>
  </div>

  <script>
    function filterProducts(){
      const input = document.getElementById("searchInput").value.toLowerCase();
      const cards = document.querySelectorAll(".product-card");

      cards.forEach(card => {
        const title = card.querySelector("h3").innerHTML.toLowerCase();
        card.style.display = title.includes(input) ? "block" : "none";
      });
    }
    function toggleDetails(button){
      const card = button.closest(".product-card");
      const details = card.querySelector(".details");

      details.classList.toggle("show");
    }


    function addProduct(title, imagepath, description, price, seller_name, address, phno){
      const card = `
      <div class="product-card">
        <img src="${imagepath}" />
        <h3>${title}</h3>
        <p>${description}</p>
        <span class="price" style="display:block;">Rs.${price}</span>
        <button class="btn" onclick="toggleDetails(this)">Details</button>
        <div class='details'>
          <p>Seller: ${seller_name}</p>
          <p>Address: ${address}</p>
          <p>Phone Number: ${phno}</p>
        </div>
      </div>
      `
      let parent = document.getElementById("marketGrid");
      parent.insertAdjacentHTML('beforeend', card);
    }


    

    addProduct("School Backpack", "Images/bag.jpg", "Durable school backpack with multiple compartments", 1200, "Aayush Thapa", "Butwal", "9801234567");

    addProduct("Biology Notes", "Images/Biology.webp", "Complete biology notes for Grade 11 & 12", 300, "Suman Acharya", "Pokhara", "9812345670");

    addProduct("Maths Guide Book", "Images/maths.jpg", "Solved examples and practice questions", 450, "Ritesh Sharma", "Chitwan", "9845678901");

    addProduct("Physics Notes", "Images/physics.jpeg", "Handwritten physics notes with diagrams", 350, "Anish Karki", "Kathmandu", "9861234509");

    addProduct("Chemistry Notes", "Images/chemistry.jpg", "Organic and inorganic chemistry notes", 400, "Prakash Bista", "Dharan", "9856789012");

    addProduct("Reference Book", "Images/book.jpg", "Useful reference book for entrance preparation", 700, "Bikram Shrestha", "Lalitpur", "9809876543");

    addProduct("Casual Shoes", "Images/shoes.webp", "Comfortable casual shoes for daily use", 1800, "Rohan Pandey", "Biratnagar", "9811122233");

    addProduct("Math Copy Set", "Images/copy.jpg", "Set of ruled copies for mathematics practice", 200, "Sandesh Adhikari", "Hetauda", "9840011223");

    addProduct("Advanced Calculator", "Images/calcu.webp", "Scientific calculator suitable for IOE entrance", 950, "Dipesh Khadka", "Bhaktapur", "9860099887");

    addProduct("Biology Practical File", "Images/Biology.webp", "Well-maintained biology practical record file", 250, "Nabin Poudel", "Tansen", "9823456710");

  </script>

</body>
</html>