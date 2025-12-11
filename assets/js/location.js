function fetchNearestBranch(lat, lng) {
  fetch('get_nearest_branch.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `lat=${lat}&lng=${lng}`
  })
  .then(response => response.json())
  .then(data => {
    if (data.error) {
      alert(data.error);
    } else {
      updateUI(data);
    }
  })
  .catch(error => console.error('Error:', error));
}



function updateUI(branchData) {
  const branchInfo = document.getElementById('branchInfo');
  branchInfo.innerHTML = `
    <h2>Nearest Branch: ${branchData.name}</h2>
    <p>Distance: ${branchData.distance}</p>
    <!-- Load branch-specific content -->
  `;
  
  // Example: Fetch and display menu for this branch via another AJAX
  fetch(`get_menu.php?branchId=${branchData.id}`)
    .then(response => response.json())
    .then(menu => {
      // Render menu items in UI (e.g., update a grid or list)
      const menuGrid = document.getElementById('menuGrid');
      menuGrid.innerHTML = menu.map(item => `
        <div class="dish-card">
          <h3>${item.name}</h3>
          <p>${item.price}</p>
        </div>
      `).join('');
    });
  
  // Update other UI: Delivery fee, promotions, etc.
  document.getElementById('deliveryFee').textContent = branchData.delivery_fee; // Assuming you added this to response
}