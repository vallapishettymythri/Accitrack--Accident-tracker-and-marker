<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AcciTrack+ | Dashboard</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@500&display=swap');
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

    body {
        background-image: linear-gradient(to right, #243949 0%, #517fa4 100%);
        background-repeat: no-repeat;
        background-attachment: fixed;
        background-size: cover;
    }

    .main {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
        text-align: center;
    }

    h1 {
        color: #fff;
        font-size: 44px;
        margin-bottom: 8px;
        text-shadow: 0 3px 6px rgba(0,0,0,0.3);
    }

    p.subtitle {
        color: #e0e0e0;
        font-size: 18px;
        margin-bottom: 50px;
    }

    .card-container {
        display: flex;
        gap: 40px;
        flex-wrap: wrap;
        justify-content: center;
        align-items: center;
    }

    .dashboard-card {
        width: 280px;
        height: 200px;
        border-radius: 18px;
        color: white;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        transition: 0.4s ease;
        animation: fadeInUp 0.8s ease;
    }

    .dashboard-card:hover {
        transform: translateY(-10px) scale(1.05);
        box-shadow: 0 18px 35px rgba(0,0,0,0.3);
    }

    .dashboard-card i {
        font-size: 50px;
        margin-bottom: 15px;
    }

    /* Card Colors */
    .card-contacts {
        background: linear-gradient(135deg, #ff6b6b, #d63031);
    }
    .card-hospitals {
        background: linear-gradient(135deg, #74b9ff, #0984e3);
    }

    .dashboard-card a {
        color: #fff;
        text-decoration: none;
        font-weight: 600;
        margin-top: 8px;
        display: inline-block;
        transition: 0.3s;
    }
    .dashboard-card a:hover {
        text-decoration: underline;
    }

    /* Fade-in Animation */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* ===== Mobile & Tablet Responsiveness ===== */
    @media (max-width: 1024px) {
        h1 { font-size: 38px; }
        p.subtitle { font-size: 16px; }
        .dashboard-card { width: 240px; height: 180px; }
        .dashboard-card i { font-size: 45px; }
    }

    @media (max-width: 768px) {
        h1 { font-size: 32px; }
        p.subtitle { font-size: 15px; }
        .card-container { gap: 25px; }
        .dashboard-card { width: 220px; height: 160px; }
        .dashboard-card i { font-size: 40px; }
    }

    @media (max-width: 480px) {
        h1 { font-size: 26px; }
        p.subtitle { font-size: 14px; margin-bottom: 30px; }
        .card-container { gap: 20px; flex-direction: column; }
        .dashboard-card { width: 90%; height: 140px; }
        .dashboard-card i { font-size: 35px; }
    }

    /* ===== Chatbot Styles ===== */
    .chatbot-wrapper {
        position: fixed;
        bottom: 120px; /* above SOS button */
        right: 40px;
        z-index: 1000;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 10px;
    }

    .chatbot-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: #fff;
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        overflow: hidden;
    }

    .chatbot-icon img {
        width: 30px;
        height: 30px;
    }

    .chatbot-window {
        width: 300px;
        max-width: 90%;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        display: none;
        flex-direction: column;
        overflow: hidden;
    }

    .chatbot-header {
        background: #0984e3;
        color: #fff;
        padding: 10px;
        font-weight: 600;
        text-align: center;
        position: relative;
    }

    .chatbot-close {
        position: absolute;
        right: 10px;
        top: 5px;
        cursor: pointer;
        font-size: 18px;
    }

    .chatbot-body {
        max-height: 400px;
        overflow-y: auto;
    }

    .chat-messages {
        padding: 10px;
        font-size: 14px;
    }

    .chat-input-container {
        display: flex;
        border-top: 1px solid #ddd;
    }

    .chat-input {
        flex: 1;
        padding: 10px;
        border: none;
        outline: none;
    }

    .chat-send {
        padding: 10px;
        background: #0984e3;
        color: #fff;
        border: none;
        cursor: pointer;
    }
</style>
</head>
<body>

<?php include('sidebar.php'); ?>

<div class="main">
    <h1>Welcome to Dashboard</h1>
    <p class="subtitle">Quick access to your important sections</p>

    <div class="card-container">
        <!-- Emergency Contacts Card -->
        <div class="dashboard-card card-contacts">
            <i class="fa fa-phone"></i>
            <h4>Emergency Contacts</h4>
            <a href="emergency_contacts.php">View Contacts</a>
        </div>

        <!-- Hospitals Card -->
        <div class="dashboard-card card-hospitals">
            <i class="fa fa-hospital"></i>
            <h4>Hospitals</h4>
            <a href="hospitals.php">View Hospitals</a>
        </div>
    </div>
</div>

<!-- Chatbot -->
<div class="chatbot-wrapper">
    <div class="chatbot-icon">
        <img src="https://cdn-icons-png.flaticon.com/512/4712/4712027.png" alt="Chatbot Logo" />
    </div>

    <div class="chatbot-window">
        <div class="chatbot-header">
            Chatbot
            <span class="chatbot-close">&times;</span>
        </div>
        <div class="chatbot-body">
            <div class="chat-messages"></div>
            <div class="chat-input-container">
                <input type="text" class="chat-input" placeholder="Type your question...">
                <button class="chat-send">Send</button>
            </div>
        </div>
    </div>
</div>

<script>
// Chatbot data
const qaData = {
    "accitrack": "AcciTrack+ helps report accidents quickly and get help.",
    "add contact": "Go to 'Emergency Contacts' to add contacts.",
    "hospitals list": "Nearby hospitals are in the 'Hospitals' section.",
    "contact ambulance": "Call an ambulance directly from the 'Emergency Contacts'.",
    "report accident": "Click on 'Report Accident' or call SOS immediately.",
    "data safe": "Yes, your personal data is securely stored.",
    "update profile": "Go to your profile settings to update information.",
    "emergency numbers": "You can find emergency numbers in the 'Emergency Contacts' section.",
    "contact hospital": "Yes, the hospital numbers are listed under 'Hospitals'.",
    "use dashboard": "You can view contacts, hospitals, and report emergencies from this dashboard."
};

// Elements
const icon = document.querySelector(".chatbot-icon");
const chatWindow = document.querySelector(".chatbot-window");
const closeBtn = document.querySelector(".chatbot-close");
const chatMessages = document.querySelector(".chat-messages");
const chatInput = document.querySelector(".chat-input");
const sendBtn = document.querySelector(".chat-send");

let firstOpen = true;
let chatEnded = false;

// Open chatbot
icon.addEventListener("click", () => {
    chatWindow.style.display = "flex";

    if (firstOpen || chatEnded) {
        chatMessages.innerHTML = '';
        const botMsg = document.createElement("div");
        botMsg.style.textAlign = "left";
        botMsg.style.margin = "5px 0";
        botMsg.innerHTML = `<strong>Bot:</strong> Hi! How may I assist you today?`;
        chatMessages.appendChild(botMsg);
        chatMessages.scrollTop = chatMessages.scrollHeight;
        firstOpen = false;
        chatEnded = false;
    }
});

// Close chatbot
closeBtn.addEventListener("click", () => {
    chatWindow.style.display = "none";
    chatEnded = true;
});

// Send message
sendBtn.addEventListener("click", () => {
    if (chatEnded) return; // prevent sending after end

    const question = chatInput.value.trim();
    if (!question) return;

    const userMsg = document.createElement("div");
    userMsg.style.textAlign = "right";
    userMsg.style.margin = "5px 0";
    userMsg.innerHTML = `<strong>You:</strong> ${question}`;
    chatMessages.appendChild(userMsg);

    const lowerQuestion = question.toLowerCase();
    let answer = "Sorry, I don't understand that.";

    for (let key in qaData) {
        if (lowerQuestion.includes(key)) {
            answer = qaData[key];
            break;
        }
    }

    const botMsg = document.createElement("div");
    botMsg.style.textAlign = "left";
    botMsg.style.margin = "5px 0";
    botMsg.innerHTML = `<strong>Bot:</strong> ${answer}`;
    chatMessages.appendChild(botMsg);

    chatInput.value = "";
    chatMessages.scrollTop = chatMessages.scrollHeight;
});

// Enter key sends message
chatInput.addEventListener("keypress", (e) => {
    if (e.key === "Enter") sendBtn.click();
});
</script>

</body>
</html>
