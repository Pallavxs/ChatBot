<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="UTF-8">
  <title>Drop Down Sidebar Menu | CodingLab</title>
  <link rel="stylesheet" href="dashboard.css">
  <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar close">
    <div class="logo-details">
      <i class='bx bxl-c-plus-plus'></i>
      <span class="logo_name">ChatBot</span>
    </div>

  <!-- Navbar -->
  <ul class="nav-links">
    <li>
      <a href="#">
        <i class='bx bx-grid-alt' ></i>
        <span class="link_name">Dashboard</span>
      </a>
      <ul class="sub-menu blank">
        <li><a class="link_name" href="#">Dashboard</a></li>
      </ul>
    </li>
    <li>
      <div class="iocn-link">
        <a href="#">
          <i class="bx bx-tachometer"></i>
          <span class="link_name">Performance</span>
        </a>
        <!-- <i class='bx bxs-chevron-down arrow' ></i> -->
      </div>
      <ul class="sub-menu">
        <li><a class="link_name" href="#">Performance</a></li>
      </ul>
      <!-- <ul class="sub-menu">
        <li><a class="link_name" href="#">Category</a></li>
        <li><a href="#">HTML & CSS</a></li>
        <li><a href="#">JavaScript</a></li>
        <li><a href="#">PHP & MySQL</a></li>
      </ul> -->
    </li>
    <li>
      <div class="iocn-link">
        <a href="#">
          <i class='bx bxs-book-add'></i>
          <span class="link_name">Management</span>
        </a>
        <!-- <i class='bx bxs-chevron-down arrow' ></i> -->
      </div>
      <ul class="sub-menu">
        <li><a class="link_name" href="#">Management</a></li>
      </ul>
      <!-- <ul class="sub-menu">
        <li><a class="link_name" href="#">Posts</a></li>
        <li><a href="#">Web Design</a></li>
        <li><a href="#">Login Form</a></li>
        <li><a href="#">Card Design</a></li>
      </ul> -->
    </li>
    <li>
      <a href="#">
        <i class='bx bx-pie-chart-alt-2' ></i>
        <span class="link_name">Analytics</span>
      </a>
      <ul class="sub-menu blank">
        <li><a class="link_name" href="#">Analytics</a></li>
      </ul>
    </li>
    <li>
      <a href="#">
          <i class='bx bxs-shopping-bags'></i>
        <span class="link_name">User</span>
      </a>
      <ul class="sub-menu blank">
        <li><a class="link_name" href="#">User</a></li>
      </ul>
    </li>
    <li>
      <div class="iocn-link">
        <a href="#">
          <i class='bx bx-dock-bottom'></i>
          <span class="link_name">Conversation</span>
        </a>
        <!-- <i class='bx bxs-chevron-down arrow' ></i> -->
      </div>
      <ul class="sub-menu">
        <li><a class="link_name" href="#">Conversation</a></li>
      </ul>
      <!-- <ul class="sub-menu">
        <li><a class="link_name" href="#">Plugins</a></li>
        <li><a href="#">UI Face</a></li>
        <li><a href="#">Pigments</a></li>
        <li><a href="#">Box Icons</a></li>
      </ul> -->
    </li>
    <li>
      <a href="#">
          <i class='bx bx-chat'></i>
        <span class="link_name">Support</span>
      </a>
      <ul class="sub-menu blank">
        <li><a class="link_name" href="#">Support</a></li>
      </ul>
    </li>
    <li>
      <a href="#">
        <i class='bx bx-history'></i>
        <span class="link_name">History</span>
      </a>
      <ul class="sub-menu blank">
        <li><a class="link_name" href="#">History</a></li>
      </ul>
    </li>
    <li>
      <a href="#">
        <i class='bx bx-cog' ></i>
        <span class="link_name">Setting</span>
      </a>
      <ul class="sub-menu blank">
        <li><a class="link_name" href="#">Setting</a></li>
      </ul>
    </li>
    <li>
  <div class="profile-details">
    <div class="profile-content">
      <img src="Chatbot-Logo2.png" alt="profileImg">
    </div>
    <div class="name-job">
      <div class="profile_name">Admin</div>
      <div class="job">Chatbot</div>
    </div>
    <i class='bx bx-log-out' ></i>
  </div>
</li>
</ul>
</div>
<section class="home-section">
  <div class="home-content">
    <i class='bx bx-menu' ></i>
    <!-- <span class="text">Drop Down Sidebar</span> -->
  </div>


  <!-- Main Content -->
  <div class="main-content">
    <h2>Welcome to the Chatbot Dashboard</h2>
    <p>A chatbot based on a Knowledge Graph knows how to interpret requests from the users delivering meaningful answers straight away.</p>
    <!-- Replace the canvas with an img tag for the graph image -->
    <img src="graph3.jpg" alt="Graph" class="graph-image">
  </div>

  <!-- Footer -->
  <footer class="footer">
    
    <div class="foot-panel1">   
      Back to Top
  </div>


  <div class="foot-panel2">   
      <ul> 
          <p>Creators Name</p>
          <p>Pallav</p>
          <p>Arjun</p>
          <p>Pulkit</p>
          <p>Ashutosh</p>
          <p>Kunvar Manvendra</p>
          <p>Alice</p>
      </ul>
      <ul> 
          <p>Solutions</p>
          <a>Careers</a>
          <a>Customer Support</a>
          <a>Sales</a>
          <a>Education</a>
         
      </ul>
      <ul> 
          <p>Resources</p>
          <a>Help Center</a>
          <a>API & Developers</a>
          <a>ChatBot Academy</a>
          <a>Chatbot Best Practices</a>
          <a>System Status</a>
      </ul>
      <ul> 
          <p>Company</p>
          <a>Partner Program</a>
          <a>Careers</a>
          <a>LiveChat Incubator</a>
          <a>Press</a>
          <a>Legal</a>
      </ul>
  </div>
</div>
</div>
    <div class="footer-content">
      <!-- <p>&copy; 2024 Chatbot Inc. All rights reserved.</p> -->
      <grp>$Chatbot; 2024 Chatbot Inc. All rights reserved </grp>
  </div>
  </footer>

  <!-- JavaScript -->
  <script>
  let arrow = document.querySelectorAll(".arrow");
  for (var i = 0; i < arrow.length; i++) {
    arrow[i].addEventListener("click", (e)=>{
   let arrowParent = e.target.parentElement.parentElement;//selecting main parent of arrow
   arrowParent.classList.toggle("showMenu");
    });
  }
  let sidebar = document.querySelector(".sidebar");
  let sidebarBtn = document.querySelector(".bx-menu");
  console.log(sidebarBtn);
  sidebarBtn.addEventListener("click", ()=>{
    sidebar.classList.toggle("close");
  });
  
  </script>
</body>
</html>
