<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Company Attendance Tracker</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="logo.css">


  <style>
    /* === Chatbot Floating Button === */
    #chatbotIcon {
      position: fixed;
      bottom: 25px;
      right: 25px;
      background: #007bff;
      color: white;
      border-radius: 50%;
      width: 75px;
      height: 75px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 36px;
      cursor: pointer;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
      transition: transform 0.2s ease;
      z-index: 9999;
    }
    #chatbotIcon:hover { transform: scale(1.1); }

    /* === About Us Button === */
    #aboutUsBtn {
      position: fixed;
      bottom: 110px; /* above chatbot */
      right: 25px;
      width: 75px;
      height: 75px;
      border-radius: 50%;
      background: #28a745;
      color: white;
      font-size: 36px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
      z-index: 9999;
      border: none;
    }
    #aboutUsBtn:hover { background: #218838; }

    /* === Report Button === */
    #reportBtn {
      position: fixed;
      bottom: 195px; /* above About Us button */
      right: 25px;
      width: 75px;
      height: 75px;
      border-radius: 50%;
      background: #ffc107;
      color: black;
      font-size: 36px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      box-shadow: 0 4px 10px rgba(0,0,0,0.3);
      z-index: 9999;
      border: none;
    }
    #reportBtn:hover { background: #e0a800; }

    /* === Chatbot Container === */
    #chatbotContainer {
      position: fixed;
      bottom: 115px;
      right: 25px;
      width: 340px;
      height: 460px;
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.3);
      display: flex;
      flex-direction: column;
      overflow: hidden;
      z-index: 9999;
    }

    .hidden { display: none !important; }

    /* Header */
    #chatbotHeader {
      background: #007bff;
      color: white;
      padding: 14px;
      text-align: center;
      font-weight: bold;
      position: relative;
      font-size: 16px;
    }
    #chatbotHeader span#closeChat {
      position: absolute;
      right: 10px;
      top: 10px;
      cursor: pointer;
      font-size: 18px;
    }

    /* Messages */
    #chatbotMessages {
      flex: 1;
      padding: 12px;
      background: #f9f9f9;
      overflow-y: auto;
      font-size: 14px;
      display: flex;
      flex-direction: column;
    }
    .chat-user {
      align-self: flex-end;
      background: #007bff;
      color: white;
      padding: 8px 12px;
      border-radius: 12px 12px 0 12px;
      margin: 6px 0;
      max-width: 80%;
      word-wrap: break-word;
    }
    .chat-bot {
      align-self: flex-start;
      background: #e0e0e0;
      color: #333;
      padding: 8px 12px;
      border-radius: 12px 12px 12px 0;
      margin: 6px 0;
      max-width: 80%;
      word-wrap: break-word;
    }

    /* Input area */
    #chatbotInputArea {
      display: flex;
      flex-direction: column;
      border-top: 1px solid #ddd;
      padding: 10px;
      background: #fff;
    }
    #chatbotInput {
      width: 100%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
      outline: none;
      margin-bottom: 8px;
      font-size: 14px;
    }
    #chatbotSend {
      width: 100%;
      padding: 10px;
      background: #007bff;
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
    }
    #chatbotSend:hover { background: #0056b3; }

    /* === About Us Modal === */
    #aboutUsModal {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.5);
      display: none;
      justify-content: center;
      align-items: center;
      z-index: 20000;
    }
    #aboutUsModal.show { display: flex; }

    #aboutUsContent {
      background: #fff;
      padding: 25px 40px;
      border-radius: 15px;
      text-align: center;
    }
    #aboutUsContent h3 { margin-bottom: 10px; color: #00bfff; }
    #aboutUsContent p { margin: 5px 0; color: #000; font-weight: bold; font-size: 16px; }
    #aboutUsContent button { margin-top: 15px; padding: 8px 15px; border: none; background: #007bff; color: white; border-radius: 8px; cursor: pointer; }
    #aboutUsContent button:hover { background: #0056b3; }

    /* === Report Modal === */
    #reportModal {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.5);
      display: none;
      justify-content: center;
      align-items: center;
      z-index: 20000;
    }
    #reportModal.show { display: flex; }

    #reportContent {
      background: #fff;
      padding: 25px 40px;
      border-radius: 15px;
      text-align: center;
    }
    #reportContent h3 { margin-bottom: 10px; color: #00bfff; }
    #reportContent textarea {
      width: 100%;
      height: 100px;
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ccc;
      margin-bottom: 10px;
      resize: none;
    }
    #reportContent button { padding: 8px 15px; border: none; border-radius: 8px; cursor: pointer; }
    #submitReport { background: #28a745; color: white; }
    #submitReport:hover { background: #218838; }
    #closeReport { background: #007bff; color: white; margin-left: 10px; }
    #closeReport:hover { background: #0056b3; }

  </style>
</head>

<body>
<!-- ✅ FIXED LOGO HEADER -->
  <div class="logo-header">
    <img src="yihyun12.png" alt="Company Logo">
  </div>

<div class="container">

  <!-- USER LOGIN/REGISTER -->
  <div id="userPage" class="auth-container">
    <div class="auth-box">
      <!-- LOGIN -->
      <div class="form-box" id="loginForm">
        <h2>LOGIN</h2>
        <form action="login.php" method="POST" id="loginFormElement">
          <input type="text" name="username" id="loginUsername" placeholder="username" required>
          <input type="password" name="password" id="loginPassword" placeholder="password" required>
          <button class="btn primary" id="loginBtn" type="submit">Login</button>
        </form>
        <p>Don't have an account? <button id="tabRegister" class="switch-btn" type="button">Sign up</button></p>
        <p class="link" id="goToAdminLogin">Admin Login</p>
      </div>

      <!-- REGISTER -->
      <div class="form-box hidden fade" id="registerForm">
        <h2>REGISTER</h2>
        <form action="register.php" method="POST" id="registerFormElement">
          <input type="text" name="username" id="regUsername" placeholder="username" required>
          <input type="password" name="password" id="regPassword" placeholder="password" required>
          <button class="btn secondary" id="registerBtn" type="submit">Register</button>
        </form>
        <p>Already have an account? <button id="tabLogin" class="switch-btn" type="button">Login</button></p>
      </div>

      <div class="welcome-side" id="userWelcome">
        <h2>HELLO USER!</h2>
      </div>
    </div>
  </div>

  <!-- USER TRACKER -->
  <div id="trackerPage" class="hidden">
    <h2 class="center-text">WORKFORCE ATTENDANCE</h2>
    <p class="center-text">Welcome, <span id="currentUser"></span> 🚀</p>
    <select id="status">
      <option value="">Select Status</option>
      <option value="Present">Present</option>
      <option value="On Leave">On Leave</option>
      <option value="Absent">Absent</option>
    </select>
    <button class="btn primary" id="markBtn">Attendance</button>

    <h3>Your Attendance</h3>
    <table id="attendanceTable">
      <tr><th>Date</th><th>Status</th><th>Approved</th><th>On Leave</th><th>Absent</th></tr>
    </table>

    <button class="btn danger" id="logoutBtn">Logout</button>
  </div>

  <!-- ADMIN LOGIN -->
  <div id="adminLoginPage" class="auth-container hidden">
    <div class="auth-box">
      <div class="form-box" id="adminForm">
        <h2>ADMIN LOGIN</h2>
        <input type="text" id="adminUsername" placeholder="Admin Username">
        <input type="password" id="adminPassword" placeholder="Admin Password">
        <button class="btn primary" id="adminLoginBtn">Login as Admin</button>
        <p><button id="backToUserLogin" class="switch-btn">Back to User Login</button></p>
      </div>
      <div class="welcome-side admin-welcome">
        <h2>HELLO ADMIN!</h2>
      </div>
    </div>
  </div>

  <!-- ADMIN PAGE -->
  <div id="adminPage" class="hidden">
    <h2>Admin Panel - Employee Attendance</h2>
    <table id="adminTable">
      <tr>
        <th>Employee</th>
        <th>Status</th>
        <th>Date</th>
        <th>Approved</th>
        <th>On Leave</th>
        <th>Absent</th>
        <th>Action</th>
      </tr>
    </table>

    <h3>Set Attendance</h3>
    <select id="attendanceUser"></select>
    <input type="date" id="attendanceDate" value="">
    <select id="attendanceStatus">
      <option value="">Select Status</option>
      <option value="Present">Present</option>
      <option value="On Leave">On Leave</option>
      <option value="Absent">Absent</option>
    </select>
    <button class="btn primary" id="setAttendanceBtn">Set Attendance</button>

    <button class="btn primary" id="viewCountBtn">View Attendance Summary</button>
    <button class="btn warning" id="viewReportsBtn">View User Reports</button>
    <button class="btn danger" id="adminLogout">Logout</button>
  </div>

  <!-- ADMIN SUMMARY -->
  <div id="attendanceSummaryPage" class="hidden">
    <div class="summary-header">
      <h2>Admin Attendance Summary</h2>
      <select id="summaryDateFilter"></select>
    </div>
    <table id="summaryTable" class="summary-table">
      <tr>
        <th>Name</th>
        <th>Status</th>
        <th>Approved</th>
        <th>On Leave</th>
        <th>Absent</th>
      </tr>
    </table>
    <button class="btn danger" id="backToAdminBtn">Back to Admin</button>
  </div>

  <!-- POPUPS -->
  <div id="editPopup" class="hidden popup-overlay">
    <div class="popup-box">
      <h3 id="editPopupText"></h3>
      <div class="popup-actions">
        <button class="approve-btn">Approve</button>
        <button class="unapprove-btn">Unapprove</button>
        <button class="change-date-btn">Change Date</button>
        <button class="cancel-btn">Cancel</button>
      </div>
    </div>
  </div>

  <div id="popup" class="hidden"></div>

  <div id="deleteConfirmPopup" class="hidden popup-overlay">
    <div class="popup-box">
      <h3>Are you sure you want to delete this user?</h3>
      <div class="popup-actions">
        <button id="confirmDeleteBtn" class="btn danger">Yes</button>
        <button id="cancelDeleteBtn" class="btn secondary">No</button>
      </div>
    </div>
  </div>
</div>

<!-- === CHATBOT & ABOUT US & REPORT === -->
<div id="chatbotIcon">💬</div>
<div id="aboutUsBtn">ℹ️</div>
<div id="reportBtn">⚠️</div>

<div id="chatbotContainer" class="hidden">
  <div id="chatbotHeader">Helper Bot 🤖 <span id="closeChat">✖</span></div>
  <div id="chatbotMessages"></div>
  <div id="chatbotInputArea">
    <input type="text" id="chatbotInput" placeholder="Type your question...">
    <button id="chatbotSend">Send</button>
  </div>
</div>

<!-- About Us Modal -->
<div id="aboutUsModal">
  <div id="aboutUsContent">
    <h3>Web Developers</h3>
    <p>James Dumanhog</p>
    <p>Catherine Querrer</p>
    <p>Princess Esto</p>
    <p>Louie Ruiz</p>
    <p>Mark Saile</p>
    <p>Enzo Merano</p>
    <p>Jovan Teope Jr</p>
    <p>Patrick John Sueno</p>
    <p>Nhierie Dela Torre</p>
    <p>Chris Tagapan</p>
    <p>Laurence Francisco</p>
    <p>Kian Genar</p>
    <p>Jen Constantino</p>
    <p>Said Abdulhakem</p>
    <button id="closeAboutUs">Close</button>
  </div>
</div>

<!-- Report Modal -->
<div id="reportModal">
  <div id="reportContent">
    <h3>Report an Error</h3>
    <textarea id="reportText" placeholder="Describe the error..."></textarea>
    <button id="submitReport">Submit</button>
    <button id="closeReport">Cancel</button>
  </div>
</div>


<!-- ADMIN REPORTS MODAL -->
<div id="reportsModal" class="hidden" style="position:fixed;top:0;left:0;width:100%;height:100%;
background:rgba(0,0,0,0.5);display:flex;justify-content:center;align-items:center;z-index:20000;">
  <div style="background:#fff;padding:20px;border-radius:12px;width:90%;max-width:700px;">
    <h2>User Reports</h2>
    <table id="reportsTable" style="width:100%;border-collapse:collapse;margin-top:10px;">
      <tr>
        <th>User</th>
        <th>Report</th>
        <th>Date</th>
      </tr>
    </table>
    <button style="margin-top:10px;" class="btn danger" id="closeReportsBtn">Close</button>
  </div>
</div>

<script src="script.js"></script>

<script>


document.addEventListener("DOMContentLoaded", () => {

  // === ELEMENTS (User Side) ===
  const reportBtn = document.getElementById("reportBtn");
  const reportModal = document.getElementById("reportModal");
  const closeReport = document.getElementById("closeReport");
  const submitReport = document.getElementById("submitReport");
  const reportText = document.getElementById("reportText");

  // ✅ Open Report Modal
  if (reportBtn) {
    reportBtn.addEventListener("click", () => {
      reportModal.classList.add("show");
    });
  }

  // ✅ Close Report Modal
  if (closeReport) {
    closeReport.addEventListener("click", () => {
      reportModal.classList.remove("show");
    });
  }

  // ✅ Submit Report
  if (submitReport) {
    submitReport.addEventListener("click", () => {
      const text = reportText.value.trim();
      if (text === "") return alert("Please describe the error.");

      const user = localStorage.getItem("loggedInUser") || "Unknown User";
      const reports = JSON.parse(localStorage.getItem("reports") || "[]");

      reports.push({
        user,
        text,
        date: new Date().toLocaleString()
      });

      localStorage.setItem("reports", JSON.stringify(reports));

      alert("Report submitted! ✅");
      reportText.value = "";
      reportModal.classList.remove("show");
    });
  }

  // === ADMIN SIDE ELEMENTS ===
  const viewReportsBtn = document.getElementById("viewReportsBtn");
  const reportsModal = document.getElementById("reportsModal");
  const closeReportsBtn = document.getElementById("closeReportsBtn");
  const reportsTable = document.getElementById("reportsTable");

  // ✅ Ensure buttons exist before adding event listeners (Fixes error)
  if (viewReportsBtn && reportsModal && closeReportsBtn && reportsTable) {

    // Show Reports
    viewReportsBtn.addEventListener("click", () => {
      const reports = JSON.parse(localStorage.getItem("reports") || "[]");

      reportsTable.innerHTML = `
        <tr>
          <th>User</th>
          <th>Report</th>
          <th>Date</th>
        </tr>
      `;

      reports.forEach(r => {
        const row = document.createElement("tr");
        row.innerHTML = `
          <td>${r.user}</td>
          <td>${r.text}</td>
          <td>${r.date}</td>
        `;
        reportsTable.appendChild(row);
      });

      reportsModal.classList.remove("hidden");
    });

    // Close Reports Modal
    closeReportsBtn.addEventListener("click", () => {
      reportsModal.classList.add("hidden");
    });

  }

});

const chatbotIcon = document.getElementById('chatbotIcon');
const chatbotContainer = document.getElementById('chatbotContainer');
const chatbotMessages = document.getElementById('chatbotMessages');
const chatbotInput = document.getElementById('chatbotInput');
const chatbotSend = document.getElementById('chatbotSend');
const closeChat = document.getElementById('closeChat');

const aboutUsBtn = document.getElementById('aboutUsBtn');
const aboutUsModal = document.getElementById('aboutUsModal');
const closeAboutUs = document.getElementById('closeAboutUs');

const reportBtn = document.getElementById('reportBtn');
const reportModal = document.getElementById('reportModal');
const closeReport = document.getElementById('closeReport');
const submitReport = document.getElementById('submitReport');
const reportText = document.getElementById('reportText');

let chatHistory = [];

// Chatbot Functions
function renderMessages() {
  chatbotMessages.innerHTML = '';
  chatHistory.forEach(m => {
    const msg = document.createElement('div');
    msg.className = m.sender === 'user' ? 'chat-user' : 'chat-bot';
    msg.textContent = m.text;
    chatbotMessages.appendChild(msg);
  });
  chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
}

function addMessage(sender, text) {
  chatHistory.push({ sender, text });
  renderMessages();
}

function botReply(input) {
  const msg = input.toLowerCase();
  if (msg.includes('hello') || msg.includes('hi')) return 'Hi there! 👋 How can I help you today?';
  if (msg.includes('register')) return '📝 To register, click "Sign up" on the login screen and fill in your details.';
  if (msg.includes('login')) return '🔐 Enter your username and password on the Login page to access your account.';
  if (msg.includes('attendance')) return '📅 You can mark attendance by selecting your status and clicking “Attendance”.';
  if (msg.includes('admin')) return '⚙️ Admins can log in using the Admin Login option.';
  if (msg.includes('logout')) return '🚪 Click the Logout button to log out.';
  return "🤔 I'm not sure about that. Try asking about login, register, or attendance.";
}

// Chatbot Event Listeners
chatbotIcon.addEventListener('click', () => {
  chatbotContainer.classList.toggle('hidden');
  if (!chatbotContainer.classList.contains('hidden')) {
    if (chatHistory.length === 0)
      addMessage('bot', '👋 Hello! I am your helper bot. Ask me about login, register, or attendance!');
    renderMessages();
    chatbotInput.focus();
  }
});
closeChat.addEventListener('click', () => chatbotContainer.classList.add('hidden'));
chatbotSend.addEventListener('click', () => {
  const text = chatbotInput.value.trim();
  if (!text) return;
  addMessage('user', text);
  chatbotInput.value = '';
  setTimeout(() => addMessage('bot', botReply(text)), 500);
});
chatbotInput.addEventListener('keypress', (e) => { if (e.key === 'Enter') chatbotSend.click(); });

// About Us Event Listeners
aboutUsBtn.addEventListener('click', () => aboutUsModal.classList.add('show'));
closeAboutUs.addEventListener('click', () => aboutUsModal.classList.remove('show'));

// Report Button Event Listeners
reportBtn.addEventListener('click', () => reportModal.classList.add('show'));
closeReport.addEventListener('click', () => reportModal.classList.remove('show'));


// REPORT

submitReport.addEventListener('click', () => {
  const text = reportText.value.trim();
  if(text === "") return alert("Please describe the error.");

  const user = localStorage.getItem("loggedInUser") || "Unknown User";
  const reports = JSON.parse(localStorage.getItem("reports") || "[]");

  reports.push({
    user,
    text,
    date: new Date().toLocaleString()
  });

  localStorage.setItem("reports", JSON.stringify(reports));

  alert("Report submitted! Thank you.");
  reportText.value = "";
  reportModal.classList.remove("show");
});




// === VIEW REPORTS (ADMIN SIDE) ===
const viewReportsBtn = document.getElementById("viewReportsBtn");
const reportsModal = document.getElementById("reportsModal");
const closeReportsBtn = document.getElementById("closeReportsBtn");
const reportsTable = document.getElementById("reportsTable");

viewReportsBtn.addEventListener("click", () => {
  const reports = JSON.parse(localStorage.getItem("reports") || "[]");

  // Clear existing rows except header
  reportsTable.innerHTML = `
    <tr>
      <th>User</th>
      <th>Report</th>
      <th>Date</th>
    </tr>
  `;

  reports.forEach(r => {
    const row = document.createElement("tr");
    row.innerHTML = `
      <td>${r.user}</td>
      <td>${r.text}</td>
      <td>${r.date}</td>
    `;
    reportsTable.appendChild(row);
  });

  reportsModal.classList.remove("hidden");
});

closeReportsBtn.addEventListener("click", () => {
  reportsModal.classList.add("hidden");
});



</script>

</body>
</html>