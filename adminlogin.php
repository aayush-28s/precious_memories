<?php
    require("connect.php");
?>
<html>
<head>
    <meta charset="UTF-8">
    <title>forms</title>
    <style>
        form {
            text-align: center;
            background-color: white;
            width: 600px;
            margin-left: auto;
            margin-right: auto;
            border: 1px solid #ccc;
            margin-top: 300px;
        }

        body {
            background-color: #f2f6ff;
            margin: 0%;
        }

        h1 {
            font-size: 40px;
            padding-top: 5px;
            padding-bottom: 10px;
        }


        .input-box {
            font-size: 18px;
            padding-bottom: 12px;
            margin-bottom: 36px;
            border: 0;
            border-bottom: 1px solid #ccc;
            width: 100%;
        }

        #input-type {
            padding-top: 8px;
            padding-bottom: 40px;
            padding-left: 80px;
            padding-right: 80px;
        }

        #button {
            font-size: 20px;
            background-color: red;
            padding-top: 12px;
            padding-bottom: 12px;
            padding-left: 24px;
            padding-right: 24px;
            color: white;
            border: none;
        }
        .extra{
            font-size: 20px;
            padding-top: 15px;
        }
        a{
           color: inherit;
           text-decoration: underline;
        }
        a:hover{
            color: #0056ff;
        }

    </style>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
    <title>PixelPortaits | Contact</title>
    <link rel="stylesheet" href="./styles/globals.css" />
    <meta
      name="description"
      content="Get in touch with PixelPortraits for inquiries, bookings, or collaborations."
    />
    <meta
      name="keywords"
      content="PreciousMemories, Contact, Photography, Booking, Collaborations"
    />
</head>

<body>
        <!-- navbar  -->
        <div 
      class="p-5 border flex flex-col gap-y-3 md:flex-row md:gap-y-0 items-center justify-between"
    >
      <h1 class="text-2xl font-bold">
        Precious<span class="text-red-500">Memories</span>
      </h1>
      <ul class="flex gap-2 items-center">
        <li>
          <a href="index.html" class="p-2 hover:text-red-500 transition-colors"
            >Home</a
          >
        </li>
        <li>
          <a
            href="experience.html"
            class="p-2 hover:text-red-500 transition-colors"
            >Experience</a
          >
        </li>
        <li>
          <a
            href="gallery.html"
            class="p-2 hover:text-red-500 transition-colors"
            >Gallery</a
          >
        </li>
        <li>
          <a
            href="contact.html"
            class="p-2 hover:text-red-500 transition-colors"
            >Contact</a
          >
        </li>
        <li>
          <a
            href="adminlogin.php"
            class="p-2 hover:text-red-500 transition-colors"
            >Admin Panel</a
          >
        </li>
      </ul>
    </div>
    <div id="er">
        <form method="POST">
            <h1>Admin Login Panel</h1>
            <div id="input-type">
                <div>
                    <input class="input-box" type="text" name="AdminName" placeholder="Admin Name" required>
                </div>
                <div>
                    <input class="input-box" type="text" name="AdminPassword" placeholder="Password" required>
                </div>
                <div>
                <div>
                    <button type="submit" name="SignIn" id="button">Sign In</button>
                </div>
                <div class="extra">
                    <a href="#">forgot Password</a>
                 </div>
            </div>
        </form>
    </div>
    <?php
    if(isset($_POST['SignIn']))
    {

        if (isset($_POST['AdminName']) && isset($_POST['AdminPassword'])) {
            $adminName = $_POST['AdminName'];
            $adminPassword = $_POST['AdminPassword'];
    
            // Prepare statement to avoid SQL injection
            $stmt = $con->prepare("SELECT * FROM `admin_login` WHERE `Admin_Name` = ? AND `Admin_Password` = ?");
            $stmt->bind_param("ss", $adminName, $adminPassword);
            $stmt->execute();
            $result = $stmt->get_result();
    
            if ($result->num_rows == 1) {
                session_start();
                $_SESSION['AdminLoginId']=$_POST['AdminName'];
                header("location: adminpanel.php");
            } else {
                echo"<script>alert('Invalid AdminName or Password')</script>";
            }
    
            // Close statement
            $stmt->close();
        } else {
            echo "Please provide both username and password.";
        }
    
    }
    ?>
</body>

</html>