<?php
$title = 'QuickBite - Restaurant Orders';
require_once 'layout/header.php';

$restaurantId = (int)$restaurantId;
$branchId     = (int)$branchId;

// 1. Get the orders (basic info)
$stmt = $pdo->prepare("
    SELECT 
        o.id            AS order_id,
        o.order_code,
        o.created_at,
        DATE_FORMAT(o.created_at, '%d %b %Y • %l:%i %p') AS formatted_time,
        o.status,
        o.total_amount,
        o.rider_id,
        o.payment_method,
        COALESCE(u.name, 'Walk-in Customer')          AS customer_name,
        COALESCE(u.phone_number, 'N/A')               AS phone_number,
        COALESCE(CONCAT(a.street, ', ', a.city, ', ', a.state), 'No address') AS full_address
    FROM orders o
    LEFT JOIN users u     ON u.id = o.user_id
    LEFT JOIN addresses a ON a.id = o.address_id
    WHERE o.restaurant_id = :restaurant_id
      AND o.branch_id     = :branch_id
      AND  DATE(o.created_at) = CURRENT_DATE
      AND O.status IN ('ready', 'out_for_delivery', 'delivered') 
    ORDER BY o.status
    LIMIT 50
");

$stmt->execute([
    ':restaurant_id' => $restaurantId,
    ':branch_id'     => $branchId
]);

$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

$query = "SELECT COUNT(*) AS t FROM orders  WHERE restaurant_id = $restaurantId AND branch_id = $branchId AND status = 'pending' AND  DATE(created_at) = CURRENT_DATE;";
$stmt = $pdo->prepare($query);
$stmt->execute();
$pendingCount = $stmt->fetch(PDO::FETCH_ASSOC);

$query = "SELECT COUNT(*) AS t FROM orders  WHERE restaurant_id = $restaurantId AND branch_id = $branchId AND status = 'preparing' AND  DATE(created_at) = CURRENT_DATE;";
$stmt = $pdo->prepare($query);
$stmt->execute();
$preparingCount = $stmt->fetch(PDO::FETCH_ASSOC);

$query = "SELECT COUNT(*) AS t FROM orders  WHERE restaurant_id = $restaurantId AND branch_id = $branchId AND status = 'ready' AND  DATE(created_at) = CURRENT_DATE;";
$stmt = $pdo->prepare($query);
$stmt->execute();
$readyCount = $stmt->fetch(PDO::FETCH_ASSOC);

$query = "SELECT COUNT(*) AS t FROM orders  WHERE restaurant_id = $restaurantId AND branch_id = $branchId AND status = 'out_for_delivery' AND  DATE(created_at) = CURRENT_DATE;";
$stmt = $pdo->prepare($query);
$stmt->execute();
$outForDeliveryCount = $stmt->fetch(PDO::FETCH_ASSOC);



?>
  
<!-- Main Wrapper -->
<div class="dashboard-wrapper">
  <main class="dashboard-page" id="mainContent">
    <section class="container">
      <div class="page-header">
        <h1>Orders</h1>
        <div class="stats-summary">
          <div class="stat-chip"><i class="fas fa-clock"></i> <span id="pendingCount"><?=($pendingCount['t']); ?></span>
            Pending
          </div>
          <div class="stat-chip"><i class="fas fa-fire"></i> <span
              id="preparingCount"><?=($preparingCount['t']); ?></span>
            Preparing</div>
          <div class="stat-chip"><i class="fas fa-check"></i> <span id="readyCount"><?=($readyCount['t']); ?></span>
            Ready
          </div>
          <div class="stat-chip"><i class="fas fa-check"></i> <span id="readyCount"><?=($outForDeliveryCount['t']); ?></span>
            Out For Deliver
          </div>
        </div>
      </div>

      <!-- Search & Filter -->
      <div class="controls">
        <!-- <div class="search-box">
          <input type="text" id="searchInput" placeholder="Search by Order status">
          <i class="fas fa-search"></i>
        </div> -->
        <div class="status-filter">
          <select id="statusFilter">
            <option value="">All Orders</option>
            <!-- <option value="preparing">Preparing</option> -->
            <option value="ready">Ready</option>
            <option value="out_for_deliver">out for deliver</option>
            <option value="delivered">Delivered</option>
          </select>
          <i class="fas fa-filter"></i>
        </div>
      </div>

      <!-- Order List -->
      <?php if ($orders):?>
      <ul class="order-list" id="orderList">
        <?php foreach ($orders as $rows) { ?>
        <?php  if ($rows['rider_id'] && number_format($rows['rider_id']) === number_format($userId)): ?>
        <li class="order-card" data-id="<?=$rows['order_id']; ?>" data-status="<?=$rows['status']; ?>">
          <div class="order-header">
            <div>
              <div class="order-id"><?=$rows['order_code'] ?></div>
              <div class="order-time"><?= $rows['formatted_time']; ?></div>
            </div>
            <span class="order-status status-<?=$rows['status'] ?>"><?=$rows['status'] ?></span>
          </div>
          <div class="order-body">
            <div class="order-items">
              <?php 
              $orderId = $rows['order_id'];
               $itemStmt = $pdo->prepare("
                  SELECT 
                      oi.order_id,
                      oi.quantity,
                      oi.price,
                      oi.subtotal,
                      m.name AS item_name
                  FROM order_items oi
                  LEFT JOIN menu m ON m.id = oi.menu_id
                  WHERE oi.order_id = $orderId
                  ORDER BY oi.id
              ");

              $itemStmt->execute();
              $rawItems = $itemStmt->fetchAll(PDO::FETCH_ASSOC);

            ?>
              <?php foreach($rawItems as $items): ?>
              <div class="order-item">
                <span class="item-name"><?=$items['quantity'] ?> × <?=$items['item_name'] ?></span>
                <span class="item-price">#<?=$items['price'] ?></span>
              </div>
              <?php endforeach;?>
            </div>
            <?php 
            // endforeach ?>
            <div>
              <hr><br>
              <p><strong>Customer Name: <?= htmlspecialchars($rows['customer_name']) ?></strong> • Phone Number: <?= $rows['phone_number'] ?></p>
              <hr><br>
              <p>Address: <?= htmlspecialchars($rows['full_address']) ?></p>
              <hr><br>
              <p>Payment: <?= $rows['payment_method'] ?></p>
              <hr><br>
            </div>
            <div class="order-total">
              <span class="total-label">Total</span>
              <span>#<?=$rows['total_amount'] ?></span>
            </div>
                <div style="margin-top:1rem;">
                    <form  method="POST" action="update_status.php" style="display:inline;">
                      <input type="hidden" name="order_id" value="<?= $rows['order_id'] ?>">
                      <input type="hidden" name="rider_id" value="<?= $userId ?>">
                      <input type="hidden" name="role" value="<?= $role ?>">
                      <div class="order-actions">
                      <?php switch ($rows['status']) {
                          
                          case 'ready':
                            echo '<button class="action-btn btn-delivered"  type="submit" name="status" value="out_for_delivery">
                                    <i class="fas fa-truck"></i> Out for Delivery
                                  </button>';
                            break;
                          case 'out_for_delivery':
                            echo '<button class="action-btn btn-delivered"  type="submit" name="status" value="delivered">
                                    <i class="fas fa-truck"></i> Delivered
                                  </button>
                                  ';
                            break;
                          case 'delivered':
                            echo '';
                            break;
                        } ?>
                      </div>
                    </form>
            </div>
          </div>
        </li>
        <?php endif?> 
        <?php if((!$rows['rider_id'])):?>
          <li class="order-card" data-id="<?=$rows['order_id']; ?>" data-status="<?=$rows['status']; ?>">
            <div class="order-header">
              <div>
                <div class="order-id"><?=$rows['order_code'] ?></div>
                <div class="order-time"><?= $rows['formatted_time']; ?></div>
              </div>
              <span class="order-status status-<?=$rows['status'] ?>"><?=$rows['status'] ?></span>
            </div>
            <div class="order-body">
              <div class="order-items">
                <?php 
                $orderId = $rows['order_id'];
                $itemStmt = $pdo->prepare("
                    SELECT 
                        oi.order_id,
                        oi.quantity,
                        oi.price,
                        oi.subtotal,
                        m.name AS item_name
                    FROM order_items oi
                    LEFT JOIN menu m ON m.id = oi.menu_id
                    WHERE oi.order_id = $orderId
                    ORDER BY oi.id
                ");

                $itemStmt->execute();
                $rawItems = $itemStmt->fetchAll(PDO::FETCH_ASSOC);

              ?>
                <?php foreach($rawItems as $items): ?>
                <div class="order-item">
                  <span class="item-name"><?=$items['quantity'] ?> × <?=$items['item_name'] ?></span>
                  <span class="item-price">#<?=$items['price'] ?></span>
                </div>
                <?php endforeach;?>
              </div>
              <?php 
              // endforeach ?>
              <div>
                <hr><br>
                <p><strong>Customer Name: <?= htmlspecialchars($rows['customer_name']) ?></strong> • Phone Number: <?= $rows['phone_number'] ?></p>
                <hr><br>
                <p>Address: <?= htmlspecialchars($rows['full_address']) ?></p>
                <hr><br>
                <p>Payment: <?= $rows['payment_method'] ?></p>
                <hr><br>
              </div>
              <div class="order-total">
                <span class="total-label">Total</span>
                <span>#<?=$rows['total_amount'] ?></span>
              </div>
                  <div style="margin-top:1rem;">
                      <form  method="POST" action="update_status.php" style="display:inline;">
                        <input type="hidden" name="order_id" value="<?= $rows['order_id'] ?>">
                        <input type="hidden" name="rider_id" value="<?= $userId ?>">
                        <input type="hidden" name="role" value="<?= $role ?>">
                        <div class="order-actions">
                        <?php switch ($rows['status']) {
                            
                            case 'ready':
                              echo '<button class="action-btn btn-delivered"  type="submit" name="status" value="out_for_delivery">
                                      <i class="fas fa-truck"></i> Out for Delivery
                                    </button>';
                              break;
                            case 'out_for_delivery':
                              echo '<button class="action-btn btn-delivered"  type="submit" name="status" value="delivered">
                                      <i class="fas fa-truck"></i> Delivered
                                    </button>
                                    ';
                              break;
                            case 'delivered':
                              echo '';
                              break;
                          } ?>
                        </div>
                      </form>
              </div>
            </div>
          </li>
        <?php endif?>
        <?php }?>
      </ul>
      <?php else :?>
      <!-- Empty State -->
      <div class="empty-state" id="emptyState">
        <i class="fas fa-shopping-bag"></i>
        <h3>No orders yet</h3>
        <p>Orders will appear here when customers place them.</p>
      </div>
      <?php endif; ?>
    </section>
  </main>
</div>

<script>
  // Wait for DOM to load
  document.addEventListener('DOMContentLoaded', function () {
      // const searchInput = document.getElementById('searchInput');
      const statusFilter = document.getElementById('statusFilter');
      const tableRows = document.querySelectorAll('#orderList li'); 

      function filterTable() {
          // const searchText = searchInput.value.toLowerCase().trim();
          const selectedStatus = statusFilter.value.toLowerCase();

          tableRows.forEach(row => {
              // const orderId = row.dataset.id.toLowerCase() || ''; 
              const statusCell = row.dataset.status; 
              const statusText = statusCell.toLowerCase() || '';

              // const matchesSearch = orderId.includes(searchText);
              const matchesStatus =  statusText.includes(selectedStatus);

              if (  matchesStatus) {
                  row.style.display = '';
              } else {
                  row.style.display = 'none';
              }
          });
      }

      // Trigger filter on input or select change
      // searchInput.addEventListener('input', filterTable);
      statusFilter.addEventListener('change', filterTable);

      // Optional: Trigger on Enter key
      // searchInput.addEventListener('keypress', function(e) {
      //     if (e.key === 'Enter') filterTable();
      // });
  });
</script>

<?php require_once 'layout/footer.php'; ?>