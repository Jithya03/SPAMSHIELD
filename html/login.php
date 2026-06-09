<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPAM SHIELD - Login</title>
    <link rel="stylesheet" href="../styles/login.css">
</head>

<body>
    <div class="container">
        <!-- Logo -->
        <img src="C:\Users\surth\Downloads\image1.png"
            alt="SPAM SHIELD LOGO" style="width:355px; height:150px;">
        <!-- Heading -->
        <h1>SPAM SHIELD</h1>
        <!-- Form -->
        <form id="form">

            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your name" required>


                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required>


                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>


                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>


                <input type="submit" value="Login" id="submit">
            </div>
        </form>
        <div class="footer"
            <div class="footer">
            Protecting you from spam.
        </div>


        <script>
            document.querySelector("#submit").addEventListener("click", async function(e) {
                e.preventDefault();

                const name = document.getElementById("name").value;
                const email = document.getElementById("email").value;
                const phone = document.getElementById("phone").value;
                const password = document.getElementById("password").value;

                try {
                    const response = await fetch("../backend/loginBackend.php", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/x-www-form-urlencoded",
                        },
                        body: new URLSearchParams({
                            name: name,
                            email: email,
                            phone: phone,
                            password: password,
                        }),
                    });

                    const data = await response.text();
                    if(data === "Details stored") {

                        alert("Details stored");
                        window.location.href = "../html/home.html";
                    } else {
                        alert("Error: " + data);
                    }
                } catch (error) {
                    alert(error);
                }
            });
        </script>
</body>

</html>