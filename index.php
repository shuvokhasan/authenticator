<?php require "header.php"; ?>

<?php

    if(isset($_SESSION['username'])){

        echo <<<HTML
                <div class="flex justify-center mt-10">
                    <div class="bg-slate-300 rounded-xl p-10 w-[488px]">
                        <a class="inline-block" href="dp/{$_SESSION['username']}.jpg" target="_blank">
                            <img src="dp/{$_SESSION['username']}.jpg" class="rounded-xl" width="144px" alt="Profile photo">
                        </a>
                        <br>
                        <p class="py-4">
                            Hello, {$_SESSION['username']}.<br>
                            Welcome to the Authenticator.<br>
                            You are logged in successfully.
                        </p>
                    </div>
                </div>
                HTML;

    } else{

        echo <<<HTML
                <div class="flex justify-center mt-10">
                    <div class="bg-slate-300 rounded-xl p-10 w-[488px]">
                        <p class=" pb-4">
                            <span class="block text-5xl pb-4">🤔</span>
                            Seems you're not logged in. You must login/register to enter the 'Authenticator' system.
                        </p>
                        <a class="flex justify-center items-center mt-6 py-3 px-6 rounded-xl bg-slate-500 text-white font-bold" href="login.php">Login</a>
                        <!-- <p class="text-center">Or</p> -->
                        <br>
                        <a class="flex justify-center items-center py-3 px-6 rounded-xl bg-slate-900 text-white font-bold" href="register.php">Register</a>
                    </div>
                </div>
                HTML;

    }

?>


<?php require "footer.php"; ?>