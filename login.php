<?php include 'header.php'; 

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pass = $_POST['password'];
    
    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
        if(password_verify($pass, $row['password'])){
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name'] = $row['name'];
            $_SESSION['role'] = $row['role'];
            
            if($row['role'] == 'admin'){
                echo "<script>window.location.href='admin.php';</script>";
            } else {
                echo "<script>window.location.href='dashboard.php';</script>";
            }
        } else { echo "<script>alert('Wrong Password');</script>"; }
    } else { echo "<script>alert('User not found');</script>"; }
}
?>
<div class="container">
    <div class="form-box">
        <h2 class="text-center" style="color:var(--neon-blue);">Login</h2>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login" class="btn-neon" style="width:100%;">LOGIN</button>
        </form>
        <p class="text-center" style="margin-top:15px;"><a href="signup.php" style="color:white;">Create Account</a></p>
    </div>
</div>
<?php include 'footer.php'; ?>