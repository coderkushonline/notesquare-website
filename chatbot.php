<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>NoteSquare-Chatbot</title>
  <link rel="stylesheet" href="style.css"/>
  <style>
    .container {
        background: #fff;
        width: 400px;
        padding: 2rem;
        border-radius: 18px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        animation: fadeIn 0.6s ease-in-out;
        }

    h2 {
        text-align: center;
        color: #4E73DF;
        margin-bottom: 1rem;
    }

    #chat-window {
      height: 400px;
      overflow-y: auto;
      padding: 15px;
      border: 1px solid #ccc;
      border-radius: 10px;
      background: #fafafa;
      margin-bottom: 20px;
    }
    .msg {
      padding: 10px 15px;
      border-radius: 10px;
      margin-bottom: 10px;
      max-width: 70%;
    }
    .user { background: #4a4eff; color: white; margin-left: auto; }
    .bot { background: #e1e2ff; color: #333; }

    #chat-input {
      width: 100%;
      padding: 12px;
      border-radius: 8px;
      border: 1px solid #bbb;
    }
  </style>
</head>
<body>
  <?php include 'navigation.php'; ?>
  <div class="container">
    <h2>Ask the NoteSquare Chatbot</h2>
    <div id="chat-window"></div>

    <input type="text" id="chat-input" placeholder="Type your message..." />
  </div>

<script>
const input = document.getElementById("chat-input");
const chatWindow = document.getElementById("chat-window");

function addMessage(text, sender) {
  const msg = document.createElement("div");
  msg.className = `msg ${sender}`;
  msg.textContent = text;
  chatWindow.appendChild(msg);
  chatWindow.scrollTop = chatWindow.scrollHeight;
}

async function getBotReply(message) {
  // Replace YOUR_API_KEY and endpoint with your actual chatbot API
  const response = await fetch("https://api.example.com/chat", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ prompt: message })
  });

  const data = await response.json();
  return data.reply;
}

input.addEventListener("keypress", async (e) => {
  if (e.key === "Enter" && input.value.trim() !== "") {
    const userMessage = input.value;
    addMessage(userMessage, "user");
    input.value = "";

    addMessage("...", "bot");

    const reply = await getBotReply(userMessage);

    chatWindow.removeChild(chatWindow.lastChild); // Remove ...
    addMessage(reply, "bot");
  }
});
</script>
</body>
</html>