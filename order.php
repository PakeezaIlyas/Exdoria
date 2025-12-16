<?php include 'header.php'; 
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }

$service_id = $_GET['id'] ?? 1;
$service = $conn->query("SELECT * FROM services WHERE id='$service_id'")->fetch_assoc();

if(isset($_POST['order'])){
    $uid = $_SESSION['user_id'];
    $sid = $_POST['service_id'];
    $req = $conn->real_escape_string($_POST['requirements']);
    
    // File Upload Logic
    $target_dir = "uploads/";
    $file_name = basename($_FILES["file"]["name"]);
    $target_file = $target_dir . $file_name;
    move_uploaded_file($_FILES["file"]["tmp_name"], $target_file);
    
    $proof_name = basename($_FILES["proof"]["name"]);
    $proof_target = $target_dir . $proof_name;
    move_uploaded_file($_FILES["proof"]["tmp_name"], $proof_target);

    $sql = "INSERT INTO orders (user_id, service_id, requirements, file_path, payment_proof) 
            VALUES ('$uid', '$sid', '$req', '$file_name', '$proof_name')";
            
    if($conn->query($sql)){
        echo "<script>alert('Order Placed!'); window.location.href='dashboard.php';</script>";
    }
}
?>

<div class="container">
    <div class="form-box" style="max-width:600px;">
        <h2>Order: <span style="color:var(--neon-blue);"><?php echo $service['title']; ?></span></h2>
        
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="service_id" value="<?php echo $service_id; ?>">
            
            <label>Project Details / Requirements</label>
            <textarea name="requirements" rows="5" required></textarea>
            
            <label>Upload Reference/Project File</label>
            <input type="file" name="file">
            
            <div style="background:#111; padding:15px; margin:15px 0; border:1px dashed #444;">
                <h4>Payment Info ($<?php echo $service['price']; ?>)</h4>
                <p>JazzCash/EasyPaisa: 0300-1234567</p>
                <p>Bank: HBL - 1234 5678 9000</p>
            </div>

            <label>Upload Payment Screenshot</label>
            <input type="file" name="proof" required>
            
            <button type="submit" name="order" class="btn-neon" style="width:100%;">CONFIRM ORDER</button>
        </form>
    </div>
</div>
<?php include 'footer.php'; ?>