<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR-Onboarding Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .login-container {
            margin-top: 50px;
            max-width: 400px;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.08);
        }
        .app-heading {
            font-weight: bold;
            color: #0d6efd;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

    <div class="container d-flex flex-column justify-content-center align-items-center min-vh-100">

        <h1 class="app-heading mb-4">HR-Onboarding</h1>


        <div class="login-container">
            <h4 class="text-center mb-4">Login</h4>
            <form id="loginForm">
                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input type="email" class="form-control" name="email" id="email" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" id="password" required>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Login</button>
                </div>
                <div id="error-message" class="text-danger text-center mt-2"></div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $("#loginForm").submit(function(e) {
        e.preventDefault();
        var email = $("#email").val();
        var password = $("#password").val();

        $.ajax({
            url: 'ajax/login_ajax.php',
            type: 'POST',
            data: { email: email, password: password },
            success: function(response) {
                if (response.trim() === "true") {
                    window.location.href = "dashboard.php";
                } else {
                    $("#error-message").text("Invalid email or password.");
                }
            },
            error: function() {
                $("#error-message").text("Something went wrong. Try again.");
            }
        });
    });
</script>

</html>
