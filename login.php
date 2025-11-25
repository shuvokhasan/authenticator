<?php require "header.php"; ?>
<?php require "config.php"; ?>


<?php
    if(isset($_SESSION['email'])){
        header("location: index.php");
    }
?>


<?php

if(isset($_POST['submit'])) {

    if($_POST['email'] == '' OR $_POST['password'] == '') {
        echo "Some inputs are empty";
    } else {

        $email = $_POST['email'];
        $password = $_POST['password'];

        $login = $conn->query("SELECT * FROM users WHERE email = '$email'");

        $login->execute();
        $data = $login->fetch(PDO::FETCH_ASSOC);

        if($login->rowCount() > 0) {

            if(password_verify($password, $data['password'])){

                $_SESSION['email'] = $data['email'];
                $_SESSION['username'] = $data['username'];

                header("location: index.php");

            } else {

                echo "Wrong cridentials";

            }

        } else{

            echo "Wrong cridentials";

        }

    }

}

?>

<div class="flex justify-center items-center mt-8">

  <div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">
    <form action="login.php" method="POST" class="space-y-6">

      <div>
        <h1 class="text-2xl font-bold text-center text-gray-700">Login Your Account</h1>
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
        <p class="text-gray-700">If you are not registered <a class="text-red-600 font-bold" href="register.php">register</a> Here.</p>
      </div>

    </form>
  </div>

</div>

<?php require "footer.php"; ?>