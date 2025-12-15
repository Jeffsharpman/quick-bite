<?php $title = 'QuickBite - Branches'; require_once 'layout/header.php'; 




$query = "SELECT * FROM restaurants;";
$stmt = $pdo->prepare($query);
$stmt->execute();
?>

<div class="dashboard-wrapper">
  <main class="dashboard-page" id="mainContent">
    <section class="container">
      <div class="page-header">
        <h1>Manage Restaurants</h1>
      </div>

      <table class="data-table">
        <thead>
          <tr>
            <th>Name</th>
            <th>Address</th>
            <th>Phone</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <!-- PHP loop for branches -->
           <?php while ($rows = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
          <tr>
            <td><?=$rows['name'] ?></td>
            <td><?=$rows['address'] ?></td>
            <td><?=$rows['phone_number'] ?></td>
            <td><span class="order-status status-active"><?php if ($rows['is_active'] === 1) {
              echo 'ACTIVE';
            }else {
              echo 'NOT ACTIVE';
            } ?></span></td>
            <td class="table-actions">
                      <!-- Actions: Ban/Unban, Edit, Delete -->
                      <?php if ($rows['status'] === 'active'): ?>
                        <a href="ban-restaurant.php?id=<?php echo $rows['id']; ?>&&status=banned" class=" btn-primary btn-danger">Ban</a>
                      <?php else: ?>
                        <a href="ban-restaurant.php?id=<?php echo $rows['id']; ?>&&status=active" class="btn btn-primary btn-success">Unban</a>
                      <?php endif; ?>
                    
            </td>
          </tr>
          <?php endwhile ?>
        </tbody>
      </table>
    </section>
  </main>
</div>

<?php require_once 'layout/footer.php'; ?>