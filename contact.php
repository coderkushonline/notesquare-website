<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>NoteSquare - Contact Us</title>
  <link rel="stylesheet" href="style.css"/>
  
  <link rel="icon" type="image/x-icon" href="Images/favicon.jpg">
  <style>
    /* Container */
    .container {
      padding: 40px 60px;
    }

    h1 {
      text-align: center;
      margin-bottom: 30px;
      font-size: 48px;
      font-weight: 700;
    }

    .dev-section {
      margin-bottom: 50px;
      text-align: center;
    }

    .dev-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 30px;
      margin-top: 30px;
    }

    .dev-card {
      background: rgba(255,255,255,0.25);
      padding: 20px;
      border-radius: 16px;
      backdrop-filter: blur(8px);
      transition: 0.3s;
    }

    .dev-card:hover {
      transform: translateY(-10px);
      background: rgba(255,255,255,0.32);
    }

    .dev-card img {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      object-fit: cover;
      margin-bottom: 15px;
      border: 3px solid rgba(255,255,255,0.6);
    }

    .dev-card h3 {
      font-size: 22px;
      margin-bottom: 5px;
      font-weight: 600;
    }

    .dev-card p {
      font-size: 16px;
      opacity: 0.9;
    }

    /* Form */
    .form-section {
      background: rgba(255,255,255,0.23);
      padding: 30px;
      border-radius: 20px;
      backdrop-filter: blur(8px);
      width: 70%;
      margin: 0 auto;
      margin-bottom: 40px;
    }

    .form-section h2 {
      text-align: center;
      margin-bottom: 20px;
    }

    form input, form textarea {
      width: 100%;
      padding: 14px 20px;
      margin-bottom: 20px;
      border-radius: 12px;
      border: none;
      outline: none;
      background: rgba(255,255,255,0.25);
      color: #fff;
      font-size: 16px;
    }

    form textarea {
      height: 150px;
      resize: none;
    }

    .btn-submit {
      padding: 12px 20px;
      width: 100%;
      background: rgba(255,255,255,0.35);
      border: none;
      border-radius: 12px;
      font-size: 18px;
      color: #fff;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
      backdrop-filter: blur(5px);
    }

    .btn-submit:hover {
      background: rgba(255,255,255,0.5);
    }

    @media(max-width: 768px){
      /* nav { padding: 20px 30px; }  Removed to avoid conflict with style.css */
      .form-section { width: 90%; }
      h1 { font-size: 36px; }
    }
  </style>
</head>
<body>

  <?php include 'navigation.php'; ?>

  <div class="container">
    <h1>Contact Us</h1>

    <!-- Developer Info Section -->
    <div class="dev-section">
      <h2>Meet Our Developers</h2>
      <div class="dev-grid">

        <div class="dev-card">
          <img src="Images/developers/nischal.jpg" />
          <h3>Nischal Subedi</h3>
          <p>Frontend Developer & UI Designer</p>
        </div>

        <div class="dev-card">
          <img src="Images/developers/kushal.jpg" />
          <h3>Kushal Adhikari</h3>
          <p>Backend & AI Engineer</p>
        </div>

        <div class="dev-card">
          <img src="Images/developers/suman.jpg" />
          <h3>Suman Bhandari</h3>
          <p>Frontend Associate</p>
        </div>

        <div class="dev-card">
          <img src="https://via.placeholder.com/150" />
          <h3>Manish Adhikari</h3>
          <p>Documentor & Presentation Builder</p>
        </div>

        <div class="dev-card">
          <img src="Images/developers/gaurav.jpg" />
          <h3>Gaurav Paudel</h3>
          <p>Frontend Associate</p>
        </div>

      </div>
    </div>

    <!-- Form Section -->
    <div class="form-section">
      <h2>Report an Issue</h2>
      <form>
        <input type="text" name="name" placeholder="Your Name" required />
        <input type="email" name="email" placeholder="Your Email" required />
        <textarea name="detail" placeholder="Describe your issue..." required></textarea>
        <button class="btn-submit">Submit Issue</button>
      </form>
    </div>
  </div>
</body>
</html>
