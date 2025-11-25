<?php require "header.php"; ?>
<?php require "config.php"; ?>

<?php

    if(isset($_POST['submit'])) {

        if($_POST['name'] == '' OR $_POST['username'] == '' OR $_POST['password'] == '' OR $_POST['email'] == '') {

            echo "All fields must be filled";

        } else {

            $name = $_POST['name'];
            $username = $_POST['username'];
            $password = $_POST['password'];
            $email = $_POST['email'];

            $insert = $conn->prepare("INSERT INTO users (name, username, password, email) VALUES (:name, :username, :password, :email)");

            $insert->execute([
                ':name' => $name,
                ':username' => $username,
                ':password' => password_hash($password, PASSWORD_DEFAULT),
                ':email' => $email,
            ]);

        }
    }

?>

<!-- Form -->
<div class="flex justify-center items-center mt-8">

  <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">
    <form action="register.php" method="POST" class="space-y-6">

      <div>
        <h1 class="text-2xl font-bold text-center text-gray-700">Register New Account</h1>
      </div>

      <!-- Name -->
      <div>
        <label for="name" class="text-gray-700 font-medium">Name<br></label>
        <input type="text" id="name" name="name" class="w-full mt-1 p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <!-- Username -->
      <div>
        <label for="user-name" class="text-gray-700 font-medium">Username<br></label>
        <input type="text" id="user-name" name="username" class="w-full mt-1 p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <!-- Email -->
      <div>
        <label for="email" class="text-gray-700 font-medium">Email<br></label>
        <input type="email" id="email" name="email" class="w-full mt-1 p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <!-- Password -->
      <div>
        <label for="password" class="text-gray-700 font-medium">Password<br></label>
        <input type="password" id="password" name="password" class="w-full mt-1 p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>

      <!-- Submit Button -->
      <div>
        <button name="submit" type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition">Submit</button>
      </div>

      <div>
        <p class="text-gray-700">If you already registered <a class="text-red-600 font-bold" href="login.php">Login</a> Here.</p>
      </div>

    </form>
  </div>

</div>

<?php require "footer.php"; ?>