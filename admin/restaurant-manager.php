<?php $title = 'QuickBite - Restaurants'; require_once 'layout/header.php'; ?>

<div class="dashboard-wrapper">
  <main class="dashboard-page" id="mainContent">
    <section class="container">
      <div class="page-header">
        <h1>Restaurants</h1>
        <button class="add-dish-btn"><i class="fas fa-download"></i> Export</button>
      </div>

      <div class="page-header">
        <a href="restaurant-add-manager.php" class="add-dish-btn">
          <i class="fas fa-plus"></i> Add Manager
        </a>
      </div>

      <div class="controls">
        <div class="search-box">
          <input type="text" placeholder="Search restaurants...">
          <i class="fas fa-search"></i>
        </div>
      </div>

      <table class="data-table">
        <thead>
          <tr>
            <th>Name</th>
            <th>Phone</th>
            <th>Orders</th>
            <th>Total Revenue</th>
            <th>Last Order</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php
          // The combined SQL query (assuming a 'restaurants' table with id, name, phone_number)
          $sql = "
            SELECT
                r.id,
                r.name,
                r.phone_number,
                COUNT(o.id) AS total_delivered_orders,
                SUM(o.total_amount) AS total_revenue,
                MAX(o.created_at) AS last_order_date
            FROM
                users r
            LEFT JOIN
                orders o ON r.branch_id = o.branch_id AND o.status = 'delivered'
            WHERE r.role = 'branch_manager'
            AND  r.restaurant_id = $restaurantId
            GROUP BY
                r.id, r.name, r.phone_number
            ORDER BY
                r.id;
        ";

          $stmt = $pdo->query($sql);

          while ($restaurant_stats = $stmt->fetch(PDO::FETCH_ASSOC)):
              // COUNT() will be 0 and SUM() will be NULL if no delivered orders exist,
              // so we use the null coalescing operator for safety.
              $orderCount = (int)$restaurant_stats['total_delivered_orders'];
              $totalRevenue = (float)($restaurant_stats['total_revenue'] ?? 0);
              $lastOrderDate = $restaurant_stats['last_order_date'];

              // Safely format the last order date
              $formattedDate = $lastOrderDate ? date('D, M d, Y', strtotime($lastOrderDate)) : 'N/A';
          ?>
            <tr>
                <td><?= htmlspecialchars($restaurant_stats['name']) ?></td>
                <td><?= htmlspecialchars($restaurant_stats['phone_number']) ?></td>
                <td><?= $orderCount ?></td>
                <td>₦<?= number_format($totalRevenue, 2) ?></td>
                <td><?= $formattedDate ?></td>
                <td class="table-actions">
                    <button><i class="fas fa-eye"></i></button>
                    <!-- <a href="edit-restaurant.php?id=<?
                    //  = $restaurant_stats['id'] ?>"><i class="fas fa-edit"></i></a>
                    <button onclick="if(confirm('Are you sure you want to delete this restaurant?')) { window.location.href='delete-restaurant.php?id=<?
                    //  = $restaurant_stats['id'] ?>'; }"><i class="fas fa-trash"></i></button> -->

                    <a href="delete-address?id=<?= $restaurant_stats['id'] ?>" 
                      class="btn-sm btn-delete">
                      <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="delete-manager.php?id=<?= $restaurant_stats['id'] ?>" 
                      class="btn-sm btn-delete" 
                      onclick="return confirm('Delete this Manager?')">
                      <i class="fas fa-trash"></i> Delete
                    </a>
                </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </section>
  </main>
</div>

<?php require_once 'layout/footer.php'; ?>