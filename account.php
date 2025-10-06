<?php
session_start();
$data_file = 'user_data.txt';
$login_error = '';
$register_error = '';
$register_success = '';


if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    setcookie('username', '', time() - 3600, '/');
    setcookie('password', '', time() - 3600, '/');
    header("Location: account.php");
    exit();
}


if (isset($_POST['login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $remember = isset($_POST['remember']);

    $found = false;
    if (file_exists($data_file)) {
        $lines = file($data_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (strpos($line, ':') !== false) {
                list($user, $pass) = explode(':', $line, 2);
                $user = trim($user);
                $pass = trim($pass);
                if ($user === $username && $pass === $password) {
                    $found = true;
                    break;
                }
            }
        }
    }

    if ($found) {
        $_SESSION['user'] = $username;

        if ($remember) {
            setcookie('username', $username, time() + (86400 * 30), "/");
            setcookie('password', $password, time() + (86400 * 30), "/");
        } else {
            setcookie('username', '', time() - 3600, "/");
            setcookie('password', '', time() - 3600, "/");
        }

        header("Location: account.php");
        exit();
    } else {
        $login_error = "Invalid username or password!";
    }
}

// Handle registration (auto-login)
if (isset($_POST['register'])) {
    $new_user = trim($_POST['new_username'] ?? '');
    $new_pass = trim($_POST['new_password'] ?? '');

    if (empty($new_user) || empty($new_pass)) {
        $register_error = "Please fill in all fields!";
    } else {
        $exists = false;
        if (file_exists($data_file)) {
            $lines = file($data_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (strpos($line, ':') !== false) {
                    list($user,) = explode(':', $line, 2);
                    $user = trim($user);
                    if ($user === $new_user) {
                        $exists = true;
                        break;
                    }
                }
            }
        }
        if ($exists) {
            $register_error = "Username already exists!";
        } else {
            file_put_contents($data_file, $new_user . ':' . $new_pass . PHP_EOL, FILE_APPEND | LOCK_EX);
            $_SESSION['user'] = $new_user; // Auto-login after registration
            header("Location: account.php");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Account - THE OCT SHOP</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500&display=swap" rel="stylesheet">
<style>
* { box-sizing: border-box; }
body { margin:0; font-family:'Poppins',sans-serif; color:#2c2c2c; background-image: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSU_KfFB5YGKyDJpEY3uiaXwFKJJVH45NSC6g&s'); background-size:cover; background-repeat:no-repeat; }
header { text-align:center; padding:20px; }
.logo { width:100px; height:100px; border-radius:50%; border:3px solid #f6a5c0; object-fit:cover; }
header h1 { font-size:50px; font-weight:bold; margin:10px 0 0 0; }
nav { margin:20px auto; text-align:center; overflow-x:auto; }
nav table { margin:0 auto; border-collapse:collapse; width:98%; min-width:800px; }
nav th { padding:12px 16px; background-color:#f8d7dd; border-right:2px solid #f6a5c0; transition:0.3s; }
nav th:last-child { border-right:none; }
nav th:hover { background-color:#f2a7bd; transform:scale(1.05); }
nav th a { text-decoration:none; color:#3a3a3a; font-weight:600; display:block; }
.top-button { position:fixed; top:20px; z-index:999; }
.top-left-button { left:20px; }
.top-right-button { right:20px; }
.top-button a { display:flex; align-items:center; gap:8px; padding:10px 20px; font-weight:bold; background-color:#f8d7dd; border-radius:25px; cursor:pointer; text-decoration:none; color:#080808; box-shadow:0 4px 12px rgba(0,0,0,0.2); transition:0.3s; }
.top-button a:hover { background-color:#ed88a9; }
.top-button img { width:18px; height:18px; }

.account-section, .dashboard { background-color: rgba(255,255,255,0.85); margin:50px auto; padding:30px; max-width:600px; border-radius:20px; box-shadow:0 8px 20px rgba(0,0,0,0.1); text-align:center; }
.account-section h2, .dashboard h2 { color:#d63384; margin-bottom:20px; }

input { width:100%; padding:12px; margin:10px 0; border-radius:12px; border:1.5px solid #ccc; font-family:'Poppins',sans-serif; }
button { padding:12px 25px; border:none; border-radius:25px; background-color:#f8d7dd; color:#2c2c2c; cursor:pointer; font-size:16px; transition:0.2s; }
button:hover { background-color:#f2a7bd; }

.error { color:red; margin-bottom:10px; }
.success { color:green; margin-bottom:10px; }
.toggle-link { color:#d63384; font-weight:600; cursor:pointer; display:block; margin-top:10px; text-decoration:none; }
.toggle-link:hover { color:#a91c5b; }

/* Remember Me Styling */
.remember-container {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-bottom: 15px;
    font-family: 'Poppins', sans-serif;
    color: #d63384;
    font-weight: 500;
}

.remember-container input[type="checkbox"] {
    appearance: none;
    -webkit-appearance: none;
    width: 20px;
    height: 20px;
    border: 2px solid #f6a5c0;
    border-radius: 6px;
    cursor: pointer;
    position: relative;
    transition: 0.2s;
    background-color: #fff;
}

.remember-container input[type="checkbox"]:checked {
    background-color: #f8d7dd;
    border-color: #d63384;
}

.remember-container input[type="checkbox"]:checked::after {
    content: '✔';
    position: absolute;
    top: 1px;
    left: 3px;
    font-size: 14px;
    color: #d63384;
}
</style>
<script>
function showRegister() { document.getElementById('loginForm').style.display = 'none'; document.getElementById('registerForm').style.display = 'block'; }
function showLogin() { document.getElementById('registerForm').style.display = 'none'; document.getElementById('loginForm').style.display = 'block'; }
</script>
</head>
<body>

<div class="top-button top-left-button">
  <a href="cart.html"><img src="https://img.icons8.com/ios-filled/50/ffffff/shopping-cart.png" alt="Cart Icon"> Cart</a>
</div>
<div class="top-button top-right-button">
  <a href="account.php"><img src="https://img.icons8.com/ios-filled/50/ffffff/user.png" alt="User Icon"> Account</a>
</div>

<header>
  <img class="logo" src="https://dynamic.design.com/preview/logodraft/402cd17d-f562-4d09-b0f1-33cf52cc7335/image/large.png" alt="Logo">
  <h1>THE OCT SHOP</h1>
</header>

<nav>
  <table>
    <tr>
      <th><a href="index.html">HOME</a></th>
      <th><a href="bestsellers.html">BESTSELLER</a></th>
      <th><a href="newarrivals.html">NEW ARRIVALS</a></th>
      <th><a href="decorpieces.html">DECOR PIECES</a></th>
      <th><a href="homehacks.html">HOME HACKS</a></th>
      <th><a href="sippers&bottles.html">BOTTLES & SIPPERS</a></th>
      <th><a href="pendants.html">PENDANTS</a></th>
      <th><a href="faqs.html">FAQS</a></th>
      <th><a href="aboutus.html">ABOUT US</a></th>
      <th><a href="contactus.html">CONTACT US</a></th>
    </tr>
  </table>
</nav>

<?php if(!isset($_SESSION['user'])): ?>

<div class="account-section" id="loginForm">
  <h2>Login to Your Account</h2>
  <?php if(!empty($login_error)) echo "<p class='error'>$login_error</p>"; ?>
  <?php if(!empty($register_success)) echo "<p class='success'>$register_success</p>"; ?>
  <form method="POST" action="">
    <input type="text" name="username" placeholder="Username" value="<?= htmlspecialchars($_COOKIE['username'] ?? '') ?>" required>
    <input type="password" name="password" placeholder="Password" value="<?= htmlspecialchars($_COOKIE['password'] ?? '') ?>" required>

    <div class="remember-container">
      <input type="checkbox" id="remember" name="remember" <?= isset($_COOKIE['username']) ? 'checked' : '' ?>>
      <label for="remember">Remember Me</label>
    </div>

    <button type="submit" name="login">Login</button>
  </form>
  <a class="toggle-link" onclick="showRegister()">Don't have an account? Create one</a>
</div>


<div class="account-section" id="registerForm" style="display:none;">
  <h2>Create a New Account</h2>
  <?php if(!empty($register_error)) echo "<p class='error'>$register_error</p>"; ?>
  <form method="POST" action="">
    <input type="text" name="new_username" placeholder="Choose a Username" required>
    <input type="password" name="new_password" placeholder="Choose a Password" required>
    <button type="submit" name="register">Create Account</button>
  </form>
  <a class="toggle-link" onclick="showLogin()">Already have an account? Login</a>
</div>

<?php else: ?>

<div class="dashboard">
  <h2>Welcome, <?= htmlspecialchars($_SESSION['user']); ?>! 🎉</h2>
  <p>You are now logged in to your secure account.</p>
  <p>Manage your account and enjoy your personalized experience with THE OCT SHOP.</p>
  <a href="account.php?logout=true"><button>Logout</button></a>
</div>
<?php endif; ?>

</body>
</html>
