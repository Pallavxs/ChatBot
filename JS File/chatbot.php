<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="chatbot.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@48,400,0,0" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@48,400,1,0" />
    <script src="script.js" defer></script>
    <title>Chatbot</title>
</head>

<body>
    <header>
        <div class="nav-top">
            <p>Discover text</p>
            <div class="nav-2">
                <i class="fa-regular fa-message"></i>
                <p>LiveChat Connect with customers</p>
            </div>
            <div class="nav-3">
                <i class="fa-regular fa-square-check"></i>
                <p> HelpDesk Support customers with tickets</p>
            </div>
            <div class="nav-4">
                <i class="fa-regular fa-square-caret-down"></i>
                <p>KnowledgeBase Guide and educate customers</p>
            </div>
        </div>

        <div class="navbar">
            <div class="nav-logo">
                <img src="images/Chatbot-Logo2.png" alt="Logo">
            </div>
            <div class="nav-ops">
                <select name="Products">
                    <option>Features</option>
                    <option>Analytics</option>
                    <option>Connect</option>
                </select>
            </div>
            
            <div class="div-ops3">
                <select>
                    <option>Chat Widget</option>
                    <option>LiveChat</option>
                    <option>HelpDesk</option>
                </select>
            </div>
            <div class="div-ops4">
                <select>
                    <option>Help Center</option>
                    <!-- <option>API & Developers</option>
                    <option>System Status</option> -->
                </select>
            </div>

            <div class="nav-login">
                <a href="#"><p>Login</p></a>
            </div>
            <div class="nav-signup">
                <a href="#"><p>Signup</p></a>
            </div>
        </div>
    </header>
    <main>
        <div class="main">
            <div class="main-htext">
                <h1>Help customers instantly with an AI-driven chatbot</h1>
            </div>
            <div class="main-text">
                <p>ChatBot scans your website, help center, or other designated resource to provide quick and accurate AI-generated answers to customer questions.</p>
            </div>
            <div class="main-email">
                <form action="">
                    <input type="text" placeholder="Enter your business email">
                </form>
                <a id="Signup">Signup</a>
            </div>
        </div>
    </main>

    <div class="box">
        <div class="box-item">
            <div class="box-content">
                <div class="box-img" style="background-image: url(images/bots.png);"></div>
                <div class="box-contenth">
                    <h3>Standalone AI</h3>
                </div>
                <p>No dependencies on third-party providers like OpenAI, Google Bard or Bing AI.</p>
            </div>
        </div>

        <div class="box-item">
            <div class="box-content">
                <div class="box-img" style="background-image: url(images/people.png);"></div>
                <div class="box-content">
                    <h3>Right answers in a flash</h3>
                </div>
                <p>Much faster than comparable solutions, replies immediately, and hosts human-like conversations.</p>
            </div>
        </div>

        <div class="box-item">
            <div class="box-content">
                <div class="box-img" style="background-image: url(images/data.png);"></div>
                <div class="box-contenth">
                    <h3>Data secured</h3>
                </div>
                <p>All data is processed and hosted only in the ChatBot platform.</p>
            </div>
        </div>
    </div>

    <button class="chatbot-toggler">
        <span class="material-symbols-rounded">mode_comment</span>
        <span class="material-symbols-outlined">close</span>
    </button>
    <div class="chatbot">
        <header>
            <h2>Chatbot</h2>
            <span class="close-btn material-symbols-outlined">close</span>
        </header>
        <ul class="chatbox">
            <li class="chat incoming">
                <span class="material-symbols-outlined">smart_toy</span>
                <p>Hi there 👋<br>How can I help you today?</p>
            </li>
        </ul>
        <div class="chat-input">
            <textarea placeholder="Enter a message..." spellcheck="false" required></textarea>
            <span id="send-btn" class="material-symbols-rounded">send</span>
        </div>
    </div>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col" id="company">
                    <img src="images/Chatbot-Logo2.png" alt="" class="logo">
                    <div class="social">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>

                <div class="col" id="services">
                    <h3>Services</h3>
                    <div class="links">
                        <a href="#">About Us</a>
                        <a href="#">Our Services</a>
                        <a href="#">Chatbot V1.0.0</a>
                    </div>
                </div>

                <div class="col" id="useful-links">
                    <h3>Get Help</h3>
                    <div class="links">
                        <a href="#">FAQ</a>
                        <a href="#">Term-Of-Service</a>
                        <a href="#">Contact-Us</a>
                    </div>
                </div>

                <div class="col" id="contact">
                    <h3>Creators Name</h3>
                    <p>Ashutosh</p>
                    <p>Arjun</p>
                    <p>Alice</p>
                    <p>Kunvar Manvendra</p>
                    <p>Pallav</p>
                    <p>Pulkit</p>
                </div>
            </div>

            <div class="row">
                <div class="form">
                    <form action="">
                        <input type="text" placeholder="Email here...">
                        <button><i class="fa fa-paper-plane"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </footer>

</body>

</html>
