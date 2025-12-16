<?php include 'header.php'; 
if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }
$uid = $_SESSION['user_id'];
?>

<div class="container">
    <h1 class="text-center">Welcome, <?php echo $_SESSION['name']; ?></h1>
    
    <div class="grid" style="margin-bottom:40px;">
        <div class="card text-center">
            <h3>My Orders</h3>
            <h1 style="color:var(--neon-blue);">
                <?php echo $conn->query("SELECT * FROM orders WHERE user_id='$uid'")->num_rows; ?>
            </h1>
        </div>
        <div class="card text-center">
            <a href="services.php" class="btn-neon">New Order</a>
        </div>
    </div>

    <h3>Order History</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Service</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
        <?php
        $sql = "SELECT orders.id, services.title, orders.status, orders.created_at 
                FROM orders 
                JOIN services ON orders.service_id = services.id 
                WHERE user_id='$uid' ORDER BY id DESC";
        $res = $conn->query($sql);
        while($row = $res->fetch_assoc()):
        ?>
        <tr>
            <td>#<?php echo $row['id']; ?></td>
            <td><?php echo $row['title']; ?></td>
            <td style="color:var(--neon-pink);"><?php echo $row['status']; ?></td>
            <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include 'footer.php'; ?>