<?php include 'header.php'; 
// Security Check
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){ 
    header("Location: index.php"); exit(); 
}

// Update Order Status Logic
if(isset($_POST['update_status'])){
    $oid = $_POST['order_id'];
    $status = $_POST['status'];
    $conn->query("UPDATE orders SET status='$status' WHERE id='$oid'");
}
?>

<div class="container">
    <h1 style="color:var(--neon-pink);">ADMIN PANEL</h1>
    
    <h3>Manage Orders</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Service</th>
            <th>Proof</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php
        $sql = "SELECT orders.id, users.name, services.title, orders.payment_proof, orders.status 
                FROM orders 
                JOIN users ON orders.user_id = users.id 
                JOIN services ON orders.service_id = services.id 
                ORDER BY id DESC";
        $res = $conn->query($sql);
        while($row = $res->fetch_assoc()):
        ?>
        <tr>
            <td>#<?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['title']; ?></td>
            <td><a href="uploads/<?php echo $row['payment_proof']; ?>" target="_blank" style="color:var(--neon-blue);">View</a></td>
            <td><?php echo $row['status']; ?></td>
            <td>
                <form method="POST" style="display:flex; gap:5px;">
                    <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                    <select name="status" style="padding:5px; margin:0; width:auto;">
                        <option>Pending</option>
                        <option>In Progress</option>
                        <option>Completed</option>
                    </select>
                    <button type="submit" name="update_status" style="background:var(--neon-blue); border:none; padding:5px; cursor:pointer;">OK</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include 'footer.php'; ?>