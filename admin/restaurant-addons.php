<?php $title = 'QuickBite - Add-ons & Extras'; require_once 'layout/header.php'; 


$query = "SELECT id, name, price FROM addons WHERE restaurant_id = $restaurantId;";
$stmt = $pdo->prepare($query);
$stmt->execute();
?>

<div class="dashboard-wrapper">
  <main class="dashboard-page" id="mainContent">
    <section class="container">
      <div class="page-header">
        <h1>Add-ons & Extras</h1>
        <a href="restaurant-add-addon.php" class="add-dish-btn"><i class="fas fa-plus"></i> Add Extra</a>
      </div>

      <table class="data-table">
        <thead>
          <tr>
            <th>Name</th>
            <th>Price</th>
            <th>Applies To</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($rows = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
          <tr>
            <td><?=$rows['name'] ?></td>
            <td>₦<?=$rows['price'] ?></td>
            <td>Pizza, Burger</td>
            <td><span class="order-status status-active">Active</span></td>
            <td class="table-actions">
              <a href="delete-address?id=<?= $rows['id'] ?>" 
                class="btn-sm btn-delete">
                <i class="fas fa-edit"></i> Edit
              </a>
              <a href="delete-addon.php?id=<?= $rows['id'] ?>" 
                class="btn-sm btn-delete" 
                onclick="return confirm('Delete this Addon?')">
                <i class="fas fa-trash"></i> Delete
              </a>
            </td>
          </tr>
          <?php endwhile ?>
          <!-- <tr>
            <td>Plantain</td>
            <td>₦800</td>
            <td>Jollof Rice</td>
            <td><span class="order-status status-active">Active</span></td>
            <td class="table-actions">
              <button><i class="fas fa-edit"></i></button>
              <button><i class="fas fa-trash"></i></button>
            </td>
          </tr> -->
        </tbody>
      </table>
    </section>
  </main>
</div>

<?php require_once 'layout/footer.php'; ?>