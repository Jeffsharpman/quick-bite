// Simple MD5 hash for demo (not secure for prod)
function md5(str) {
  // Placeholder MD5; in real app, use proper hashing
  return btoa(str); // Base64 as placeholder
}

// Local Storage Helpers
function getRestaurants() {
  return JSON.parse(localStorage.getItem('restaurants')) || [];
}

function saveRestaurants(restaurants) {
  localStorage.setItem('restaurants', JSON.stringify(restaurants));
}

function getCurrentRestaurant() {
  const email = localStorage.getItem('currentRestaurant');
  if (!email) return null;
  const restaurants = getRestaurants();
  return restaurants.find(r => r.email === email);
}

function login(email, password) {
  const restaurants = getRestaurants();
  const restaurant = restaurants.find(r => r.email === email && r.password === md5(password));
  if (restaurant) {
    localStorage.setItem('currentRestaurant', email);
    window.location.href = 'restaurant-dashboard.html';
  } else {
    alert('Invalid credentials');
  }
}

function signup(name, email, password, address) {
  const restaurants = getRestaurants();
  if (restaurants.find(r => r.email === email)) {
    alert('Email already registered');
    return;
  }
  const newRestaurant = { name, email, password: md5(password), address, dishes: [], orders: [] };
  restaurants.push(newRestaurant);
  saveRestaurants(restaurants);
  login(email, password);
}

function logout() {
  localStorage.removeItem('currentRestaurant');
  window.location.href = 'restaurant-login.html';
}

// Check if logged in
function checkAuth() {
  if (!getCurrentRestaurant()) {
    window.location.href = 'restaurant-login.html';
  }
}

// Dish Management
function getDishes() {
  const restaurant = getCurrentRestaurant();
  return restaurant ? restaurant.dishes : [];
}

function saveDishes(dishes) {
  const restaurants = getRestaurants();
  const email = localStorage.getItem('currentRestaurant');
  const index = restaurants.findIndex(r => r.email === email);
  if (index !== -1) {
    restaurants[index].dishes = dishes;
    saveRestaurants(restaurants);
  }
}

function addDish(name, description, price, category, image) {
  const dishes = getDishes();
  dishes.push({ id: Date.now(), name, description, price: parseFloat(price), category, image });
  saveDishes(dishes);
  window.location.href = 'restaurant-menu.html';
}

function deleteDish(id) {
  let dishes = getDishes();
  dishes = dishes.filter(d => d.id !== id);
  saveDishes(dishes);
  renderDishes();
}

function editDish(id, name, description, price, category, image) {
  const dishes = getDishes();
  const dish = dishes.find(d => d.id === id);
  if (dish) {
    dish.name = name;
    dish.description = description;
    dish.price = parseFloat(price);
    dish.category = category;
    dish.image = image;
    saveDishes(dishes);
    window.location.href = 'restaurant-menu.html';
  }
}

// Order Simulation (demo data)
function getOrders() {
  const restaurant = getCurrentRestaurant();
  return restaurant ? restaurant.orders : [];
}

function saveOrders(orders) {
  const restaurants = getRestaurants();
  const email = localStorage.getItem('currentRestaurant');
  const index = restaurants.findIndex(r => r.email === email);
  if (index !== -1) {
    restaurants[index].orders = orders;
    saveRestaurants(restaurants);
  }
}

// Render Functions
function renderDishes() {
  const grid = document.getElementById('dish-grid');
  if (!grid) return;
  grid.innerHTML = '';
  const dishes = getDishes();
  dishes.forEach(dish => {
    const card = document.createElement('article');
    card.className = 'dish-card';
    card.innerHTML = `
      <div class="card-image-wrapper">
        <img src="${dish.image || '../assets/food-pizza.jpg'}" alt="${dish.name}" loading="lazy">
      </div>
      <div class="card-content">
        <h3>${dish.name}</h3>
        <p>${dish.description}</p>
        <p>$${dish.price.toFixed(2)}</p>
        <p>Category: ${dish.category}</p>
      </div>
      <div class="card-footer">
        <button onclick="editDishForm(${dish.id})">Edit</button>
        <button onclick="deleteDish(${dish.id})">Delete</button>
      </div>
    `;
    grid.appendChild(card);
  });
}

function editDishForm(id) {
  const dishes = getDishes();
  const dish = dishes.find(d => d.id === id);
  if (dish) {
    // For simplicity, prompt for edits; in real, use a form page
    const name = prompt('Name:', dish.name);
    const description = prompt('Description:', dish.description);
    const price = prompt('Price:', dish.price);
    const category = prompt('Category:', dish.category);
    const image = prompt('Image URL:', dish.image);
    editDish(id, name, description, price, category, image);
  }
}

function renderOrders() {
  const list = document.getElementById('order-list');
  if (!list) return;
  list.innerHTML = '';
  const orders = getOrders();
  if (orders.length === 0) {
    // Simulate some orders
    orders.push({ id: 1, customer: 'John Doe', items: 'Pizza', status: 'Pending' });
    orders.push({ id: 2, customer: 'Jane Smith', items: 'Burger', status: 'Completed' });
    saveOrders(orders);
  }
  orders.forEach(order => {
    const item = document.createElement('li');
    item.className = 'order-item';
    item.innerHTML = `
      <div>Order #${order.id}</div>
      <div>Customer: ${order.customer}</div>
      <div>Items: ${order.items}</div>
      <div>Status: ${order.status}</div>
      <button onclick="updateOrderStatus(${order.id}, 'Completed')">Mark Completed</button>
    `;
    list.appendChild(item);
  });
}

function updateOrderStatus(id, status) {
  const orders = getOrders();
  const order = orders.find(o => o.id === id);
  if (order) {
    order.status = status;
    saveOrders(orders);
    renderOrders();
  }
}

// Profile Update
function updateProfile(name, address) {
  const restaurants = getRestaurants();
  const email = localStorage.getItem('currentRestaurant');
  const index = restaurants.findIndex(r => r.email === email);
  if (index !== -1) {
    restaurants[index].name = name;
    restaurants[index].address = address;
    saveRestaurants(restaurants);
    alert('Profile updated');
  }
}

// Event Listeners
document.addEventListener('DOMContentLoaded', () => {
  if (window.location.pathname.includes('restaurant-dashboard.html') ||
      window.location.pathname.includes('restaurant-menu.html') ||
      window.location.pathname.includes('restaurant-orders.html') ||
      window.location.pathname.includes('restaurant-profile.html')) {
    checkAuth();
  }

  // Login Form
  const loginForm = document.getElementById('login-form');
  if (loginForm) {
    loginForm.addEventListener('submit', e => {
      e.preventDefault();
      const email = document.getElementById('email').value;
      const password = document.getElementById('password').value;
      login(email, password);
    });
  }

  // Signup Form
  const signupForm = document.getElementById('signup-form');
  if (signupForm) {
    signupForm.addEventListener('submit', e => {
      e.preventDefault();
      const name = document.getElementById('name').value;
      const email = document.getElementById('email').value;
      const password = document.getElementById('password').value;
      const address = document.getElementById('address').value;
      signup(name, email, password, address);
    });
  }

  // Add Dish Form
  const addDishForm = document.getElementById('add-dish-form');
  if (addDishForm) {
    addDishForm.addEventListener('submit', e => {
      e.preventDefault();
      const name = document.getElementById('dish-name').value;
      const description = document.getElementById('dish-desc').value;
      const price = document.getElementById('dish-price').value;
      const category = document.getElementById('dish-category').value;
      const image = document.getElementById('dish-image').value;
      addDish(name, description, price, category, image);
    });
  }

  // Profile Form
  const profileForm = document.getElementById('profile-form');
  if (profileForm) {
    const restaurant = getCurrentRestaurant();
    if (restaurant) {
      document.getElementById('restaurant-name').value = restaurant.name;
      document.getElementById('restaurant-address').value = restaurant.address;
    }
    profileForm.addEventListener('submit', e => {
      e.preventDefault();
      const name = document.getElementById('restaurant-name').value;
      const address = document.getElementById('restaurant-address').value;
      updateProfile(name, address);
    });
  }

  // Render on load
  renderDishes();
  renderOrders();

  // Logout buttons
  document.querySelectorAll('.logout-btn').forEach(btn => {
    btn.addEventListener('click', logout);
  });
});