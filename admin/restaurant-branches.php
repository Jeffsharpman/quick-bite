<?php $title = 'QuickBite - Branches'; require_once 'layout/header.php'; 




$query = "SELECT * FROM branches WHERE restaurant_id = $restaurantId;";
$stmt = $pdo->prepare($query);
$stmt->execute();
?>

<div class="dashboard-wrapper">
  <main class="dashboard-page" id="mainContent">
    <section class="container">
      <div class="page-header">
        <h1>Manage Branches</h1>
        <a href="restaurant-add-branch.php" class="add-dish-btn"><i class="fas fa-plus"></i> Add Branch</a>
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
            <td><?=$rows['branch_name'] ?></td>
            <td><?=$rows['address_line1'] ?></td>
            <td><?=$rows['phone_number'] ?></td>
            <td><span class="order-status status-active"><?php if ($rows['is_active'] === 1) {
              echo 'ACTIVE';
            }else {
              echo 'NOT ACTIVE';
            } ?></span></td>
            <td class="table-actions">
               <a href="delete-address?id=<?= $rows['id'] ?>" 
                class="btn-sm btn-delete">
                <i class="fas fa-edit"></i> Edit
              </a>
              <a href="delete-branch.php?id=<?= $rows['id'] ?>" 
                class="btn-sm btn-delete" 
                onclick="return confirm('Delete this branch?')">
                <i class="fas fa-trash"></i> Delete
              </a>
            </td>
          </tr>
          <?php endwhile ?>
        </tbody>
      </table>
    </section>
  </main>
</div>

<?php require_once 'layout/footer.php'; ?>