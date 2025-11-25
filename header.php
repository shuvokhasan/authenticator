<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authenticator</title>

    <link rel="stylesheet" href="/src/output.css">
    <script src="https://cdn.tailwindcss.com"></script>

    <style>

    /* Optional: Smooth dropdown animation */
    .dropdown-enter {
        opacity: 0;
        transform: scale(95%);
    }
    .dropdown-enter-active {
        opacity: 1;
        transform: scale(100%);
        transition: all 150ms ease-out;
    }

    </style>

</head>
<body>


  <!-- Navbar -->
  <nav class="bg-white shadow-md p-4">
    <div class="container mx-auto flex justify-between items-center">
      
      <!-- Left: Logo -->
      <div class="text-xl font-bold text-blue-600"><a href="index.php">Authenticator</a></div>

      <!-- Right: Links + Profile -->
      <div class="flex items-center space-x-4">
        
        <!-- Login & Register Links -->
        <?php if(isset($_SESSION['username'])){

            echo <<<HTML

                      <!-- Profile Image with Dropdown -->
                      <div class="relative">
                        <button id="profileBtn" class="focus:outline-none">
                          <img src="asset/profile.jpg" alt="Profile" class="w-10 h-10 rounded-full border-2 border-blue-500">
                        </button>

                        <!-- Dropdown -->
                        <div id="dropdown" class="hidden absolute right-0 mt-2 w-32 bg-white border rounded-lg shadow-md z-10">
                          <a href="logout.php" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Log out</a>
                        </div>
                      </div>

                    HTML;

          } else{ 

            echo <<<HTML

                      <a class="text-gray-700 font-bold hover:text-blue-600" href="login.php">Login</a>
                      <a class="text-gray-700 font-bold hover:text-blue-600" href="register.php">Register</a>
                      <!-- Profile Image with Dropdown -->
                      <div class="relative">
                        <button id="profileBtn" class="focus:outline-none">
                          <a href="login.php">
                            <img src="asset/profile.jpg" alt="Profile" class="w-10 h-10 rounded-full border-2 border-blue-500">
                          </a>
                        </button>
                      </div>

                    HTML;  

          }
        ?>



      </div>
    </div>
  </nav>
