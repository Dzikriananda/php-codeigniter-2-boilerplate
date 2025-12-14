    <!DOCTYPE html>
    <html lang="en">
    <head>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login</title>
        <style>
            * {
            box-sizing: border-box;
            }
            body {
                font-family: Arial, sans-serif;
                background-color: #f4f4f9;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
            }
            .login-container {
                background: #fff;
                padding: 20px;
                border-radius: 8px;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                width: 100%;
                max-width: 400px;
            }
            .login-container h2 {
                margin-bottom: 20px;
                text-align: center;
                color: #333;
            }
            .form-group {
                margin-bottom: 15px;
            }
            .form-group label {
                display: block;
                margin-bottom: 5px;
                color: #555;
            }
            .form-group input {
                width: 100%;
                padding: 10px;
                border: 1px solid #ccc;
                border-radius: 4px;
                font-size: 14px;
                
            }
            .form-group input:focus {
                border-color: #007bff;
                outline: none;
            }
            .btn {
                width: 100%;
                padding: 10px;
                background-color: #007bff;
                color: #fff;
                border: none;
                border-radius: 4px;
                font-size: 16px;
                cursor: pointer;
            }
            .btn:hover {
                background-color: #0056b3;
            }
            .error {
                color: red;
                font-size: 14px;
                margin-top: 10px;
                display: none;
            }

            .overlay {
                display: none; /* Hidden by default */
                position: fixed;
                top: 0; left: 0;
                width: 100%; height: 100%;
                background: rgba(0, 0, 0, 0.6);
                justify-content: center;
                align-items: center;
                z-index: 10;
            }
            .dialog {
                background: white;
                padding: 25px;
                border-radius: 8px;
                text-align: center;
                width: 280px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            }
            .dialog h3 {
                margin-top: 0;
                color: #e74c3c;
            }
            .close-btn {
                margin-top: 15px;
                background-color: #007bff;
                color: #fff;
                border: none;
                border-radius: 4px;
                padding: 8px 16px;
                cursor: pointer;
            }
            .close-btn:hover {
                background-color: #0056b3;
            }
        </style>
    </head>
    <body>
        <div class="login-container">
            <h2>Login</h2>
            <form id="loginForm" method="post" action="<?php echo site_url('login/authenticate'); ?>">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit" class="btn">Login</button>
                <div class="error" id="errorMessage">Invalid username or password</div>
            </form>
        </div>

        <div id="errorDialog" class="overlay" data-show="<?php echo isset($error) ? 'true' : 'false'; ?>">
            <div class="dialog">
                <h3>Login Failed</h3>
                <p><?php echo isset($error) ? $error : ''; ?></p>
                <button class="close-btn" id="closeDialog">Close</button>
            </div>
        </div>
                            

        
        <script>
            $(document).ready(function() {
                const shouldShow = $("#errorDialog").attr("data-show") === "true";


                if (shouldShow) {
                    $("#errorDialog").fadeIn(200);
                }

                $("#closeDialog").on("click", function() {
                    $("#errorDialog").fadeOut(200);
                });
            });
            // $(document).ready(function() {
            //     $("#loginForm").on("submit", function(e) {
            //         e.preventDefault();

            //         let username = $.trim($("#username").val());
            //         let password = $.trim($("#password").val());
            //         let hasError = false;

            //         $("#errorMessage").hide();

            //         // 🧩 Simple client-side validation
            //         if (username === "") {
            //             $("#errorMessage").text("Username is required").show();
            //             hasError = true;
            //         } else if (password === "") {
            //             $("#errorMessage").text("Password is required").show();
            //             hasError = true;
            //         }

            //         if (hasError) return;

            //         // 🧩 Example mock login validation (replace with AJAX to CI backend later)
            //         if (username === "admin" && password === "password") {
            //             alert("Login successful!");
            //             // window.location.href = "dashboard.html";
            //         } else {
            //             $("#errorMessage").text("Invalid username or password").show();
            //         }
            //     });
            // });
        </script>
    </body>
</html>