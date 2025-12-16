<?php include 'header.php'; 

if(isset($_POST['signup'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$pass')";
    if($conn->query($sql)){
        echo "<script>alert('Account Created! Please Login.'); window.location.href='login.php';</script>";
    } else {
        echo "<script>alert('Error: Email already exists.');</script>";
    }
}
?>
<div class="container">
    <div class="form-box">
        <h2 class="text-center" style="color:var(--neon-pink);">Sign Up</h2>
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="signup" class="btn-neon" style="width:100%;">REGISTER</button>
        </form>
    </div>
</div>
<?php include 'footer.php'; ?><?php include 'header.php'; 

if(isset($_POST['signup'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$pass')";
    if($conn->query($sql)){
        echo "<script>alert('Account Created! Please Login.'); window.location.href='login.php';</script>";
    } else {
        echo "<script>alert('Error: Email already exists.');</script>";
    }
}
?>
<div class="container">
    <div class="form-box">
        <h2 class="text-center" style="color:var(--neon-pink);">Sign Up</h2>
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="signup" class="btn-neon" style="width:100%;">REGISTER</button>
        </form>
    </div>
</div>
<?php include 'footer.php'; ?>