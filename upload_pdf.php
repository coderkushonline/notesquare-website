<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>PDF Chatbot</title>
  <link rel="stylesheet" href="style.css">
  
  <link rel="icon" type="image/x-icon" href="Images/favicon.jpg">
<style>
  body {
    font-family: "Inter", Arial, sans-serif;
    background: linear-gradient(135deg, #5b6cff, #7c3aed);
    color: white;
    margin: 0;
    padding: 0;
    min-height: 100vh;
  }

  .container {
    max-width: 820px;
    margin: 60px auto;
    background: rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    padding: 32px;
    border-radius: 20px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
  }

  h1 {
    text-align: center;
    margin-bottom: 24px;
    font-size: 2.2rem;
    font-weight: 700;
    letter-spacing: 0.5px;
  }

  input[type="file"],
  input[type="text"],
  button {
    width: 100%;
    padding: 14px;
    margin-top: 12px;
    border: none;
    border-radius: 14px;
    font-size: 16px;
    outline: none;
  }

  input[type="file"],
  input[type="text"] {
    background: rgba(255, 255, 255, 0.18);
    color: white;
  }

  input[type="text"]::placeholder {
    color: rgba(255, 255, 255, 0.7);
  }

  button {
    background: linear-gradient(135deg, #8b5cf6, #6366f1);
    color: white;
    cursor: pointer;
    font-weight: 600;
    transition: transform 0.15s ease, box-shadow 0.15s ease, opacity 0.15s ease;
  }

  button:hover {
    transform: translateY(-1px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.25);
    opacity: 0.95;
  }

  button:disabled {
    opacity: 0.5;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
  }

  #chatBox {
    margin-top: 24px;
    height: 320px;
    overflow-y: auto;
    background: rgba(15, 23, 42, 0.55);
    border: 1px solid rgba(255, 255, 255, 0.15);
    padding: 16px;
    border-radius: 16px;
  }

  .user {
    color: #93c5fd;
    margin: 10px 0;
    font-weight: 500;
  }

  .bot {
    color: #a7f3d0;
    margin: 10px 0;
    font-weight: 500;
  }

  #status {
    text-align: center;
    margin-top: 14px;
    color: #fde68a;
    font-weight: 500;
  }

  /* Scrollbar styling */
  #chatBox::-webkit-scrollbar {
    width: 8px;
  }

  #chatBox::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.25);
    border-radius: 10px;
  }

  #chatBox::-webkit-scrollbar-track {
    background: transparent;
  }

  @media (max-width: 768px) {
    .container {
        margin: 20px auto;
        padding: 20px;
        width: 90%;
    }
    h1 {
        font-size: 1.8rem;
    }
  }
</style>

</head>
<body>
  <?php include("navigation.php"); ?>
  <div class="container">
    <h1>📄 PDF Chatbot</h1>

    <!-- FILE UPLOAD -->
    <input type="file" id="pdfFile" accept="application/pdf">
    <button onclick="uploadPDF()">Upload PDF</button>

    <p id="status"></p>

    <!-- CHAT BOX -->
    <div id="chatBox"></div>

    <!-- QUESTION INPUT -->
    <input type="text" id="questionInput" placeholder="Ask a question..." disabled>
    <button onclick="askQuestion()" disabled id="askBtn" >Ask</button>
  </div>

<script>
let sessionId = null;

// ---------------- UPLOAD PDF ----------------
// ---------------- CORRECTED UPLOAD PDF FUNCTION ----------------
async function uploadPDF() {
  const fileInput = document.getElementById("pdfFile");
  const status = document.getElementById("status");

  if (!fileInput.files.length) {
    alert("Please select a PDF file.");
    return;
  }

  // 1. Clear previous session if any
  if (sessionId) {
    // Optionally call end_session here, but relying on beforeunload is fine.
  }

  const formData = new FormData();
  formData.append("file", fileInput.files[0]);

  status.innerText = "Uploading and processing PDF...";

  // Disable inputs during processing
  document.getElementById("pdfFile").disabled = true;
  document.getElementById("questionInput").disabled = true;
  document.getElementById("askBtn").disabled = true;

  try {
    const response = await fetch("http://localhost:8000/initiate", {
      method: "POST",
      body: formData,
    });

    if (!response.ok) {
        const errorText = await response.text();
        throw new Error(`Server responded with status ${response.status}: ${errorText}`);
    }

    const data = await response.json();
    sessionId = data.session_id;

    status.innerText = "✅ PDF Ready. You can now chat.";
    document.getElementById("questionInput").disabled = false;
    document.getElementById("askBtn").disabled = false;
  } catch (error) {
    console.error("Upload failed:", error);
    status.innerText = `❌ Error: Failed to process PDF. Check console.`;
  } finally {
    document.getElementById("pdfFile").disabled = false;
  }
}

// ---------------- ASK QUESTION ----------------
async function askQuestion() {
  const questionInput = document.getElementById("questionInput");
  const chatBox = document.getElementById("chatBox");

  const question = questionInput.value.trim();
  if (!question) return;

  chatBox.innerHTML += `<div class="user">You: ${question}</div>`;
  questionInput.value = "";

  const response = await fetch("http://localhost:8000/ask_pdf", {
    method: "POST",
    headers: {
      "Content-Type": "application/json"
    },
    body: JSON.stringify({
      session_id: sessionId,
      question: question
    })
  });

  const data = await response.json();

  chatBox.innerHTML += `<div class="bot">Bot: ${data.answer}</div>`;
  chatBox.scrollTop = chatBox.scrollHeight;
}

// ---------------- AUTO DELETE SESSION ----------------
window.addEventListener("beforeunload", async function () {
  if (!sessionId) return;

  navigator.sendBeacon(
    `http://localhost:8000/end_session?session_id=${sessionId}`
  );
});
</script>

</body>
</html>