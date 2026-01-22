<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TaskBuddy Auth</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:"Segoe UI",sans-serif;
}
body{
    min-height:100vh;
    background:linear-gradient(180deg,#0d1630,#111b3f);
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
}
.auth-container{
    width:100%;
    max-width:900px;
    padding:40px 60px;
    position:relative;
}
.back{
    position:absolute;
    left:20px;
    top:20px;
    font-size:24px;
}
.logo{
    position:absolute;
    right:30px;
    top:20px;
    font-size:36px;
}
.brand{
    display:flex;
    align-items:center;
    gap:8px;
    font-size:26px;
    font-weight:600;
}
.star{color:#ffd700;}
h2{margin-top:40px;font-size:32px;}
.subtitle{margin-top:10px;opacity:.8;}
.form{margin-top:35px;max-width:420px;}
label{display:block;margin:18px 0 6px;}
input{
    width:100%;
    padding:14px 18px;
    border-radius:25px;
    border:none;
    outline:none;
    font-size:16px;
}
.buttons{display:flex;gap:20px;margin-top:30px;}
.btn{
    flex:1;
    padding:16px;
    border:none;
    border-radius:18px;
    font-size:18px;
    cursor:pointer;
}
.primary,.secondary{background:#6e8fae;}
.signup-btn{background:#42b7c3;width:220px;}
.switch{margin-top:25px;font-size:18px;cursor:pointer;}
.hidden{display:none;}
</style>
</head>

<body>

<div class="auth-container">

    <div class="back">←</div>
    <div class="logo">Ü</div>

    <div class="brand">
        <span class="star">★</span>
        <span>Taskbuddy</span>
    </div>

    <!-- LOGIN -->
    <div id="login">
        <h2>Sign into your account</h2>
        <p class="subtitle">Enter your email and password to continue</p>

        <form class="form" action="login.php" method="POST">
            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <div class="buttons">
                <button class="btn primary" type="submit">LOGIN</button>
                <button class="btn secondary" type="button" onclick="showSignup()">SIGNUP</button>
            </div>
        </form>
    </div>

    <!-- SIGNUP -->
    <div id="signup" class="hidden">
        <h2>Create your account</h2>
        <p class="subtitle">Enter your email and choose a password</p>

        <form class="form" action="signup.php" method="POST">
            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <label>Re-enter password</label>
            <input type="password" name="confirm_password" required>

            <button class="btn signup-btn" type="submit">Sign up</button>
            <div class="switch" onclick="showLogin()">Already have an account</div>
        </form>
    </div>

</div>

<script>
function showSignup(){
    document.getElementById("login").classList.add("hidden");
    document.getElementById("signup").classList.remove("hidden");
}
function showLogin(){
    document.getElementById("signup").classList.add("hidden");
    document.getElementById("login").classList.remove("hidden");
}
</script>

</body>
</html>
