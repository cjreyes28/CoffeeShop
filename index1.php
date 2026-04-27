<!DOCTYPE html>
<html lang="en">
    <link rel="stylesheet" href="styles.css">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Just Do Coffee | Coffee Shop</title>
</head>
<body>
  <!--Homepage-->
    <div id="homepage">
  <header>
    <div class="logo">Brew Haven</div>
    <div class="nav-links">
      <button onclick="openModal('loginModal')">Log In</button>
      <button onclick="openModal('signupModal')">Sign Up</button>
    </div>
  </header>

  <section class="hero">
    <h1>Welcome to Brew Haven</h1>
    <p>Experience the perfect blend of quality coffee and cozy atmosphere. Join us for a cup of happiness!</p>
    <button class="cta-button" onclick="openModal('signupModal')">Join Now</button>
  </section>

<!--Features-->
  <section class="features">
    <h2>Why Choose Us</h2>
    <div class="feature-cards">
      <div class="feature-card">
        <div class="feature-img"></div>
        <h3>Premium Coffee</h3>
        <p>We source the finest beans from around the world to create our signature blends.</p>
      </div>
      <div class="feature-card">
        <div class="feature-img"></div>
        <h3>Cozy Atmosphere</h3>
        <p>Our shop provides the perfect environment to relax, work, or catch up with friends.</p>
      </div>
      <div class="feature-card">
        <div class="feature-img"></div>
        <h3>Fast Delivery</h3>
        <p>Can't come to us? We'll bring the coffee to you with our quick delivery service.</p>
      </div>
    </div>
  </section>

  <footer>
  <p>&copy; 2023 Brew Haven Coffee Shop</p>
  <div class="footer-links">
    <button onclick="openModal('loginModal')">Log In</button>
    <button onclick="openModal('signupModal')">Sign Up</button>
  </div>
</footer>
</div>

<!--Main Content-->
<div id="app" class="app-container">
  <div class="welcome-banner">
    <h2>Welcome, <span id="username">Coffee Lover</span>!</h2>
  </div>
  <div class="app-header-buttons">
    <button class="my-orders-btn" onclick="toggleOrders()">My Orders</button>
    <button class="logout-btn" onclick="logout()">Log Out</button>
  </div>
</div>

<div class="orders-dropdown" id="ordersDropdown">
  <div class="orders-header">
    <h3>Your Orders</h3>
    <button class="quantity-btn" onclick="closeOrders()">X</button>
  </div>
  
  <div class="orders-items" id="orderItems">
    <!--Ordered items-->
  </div>
  
  <div class="orders-total">
    <span>Total:</span>
    <span id="ordersTotal">0.00</span>
  </div>

  <div class="orders-buttons">
    <button class="clear-orders-btn" onclick="clearCart()">Clear</button>
    <button class="buy-btn" onclick="purchaseItems()">Buy Now</button>
  </div>
</div>

<!--HOT COFFEE MENU-->
<section class="menu-section">
  <h2>Hot Coffee</h2>
  <div class="coffee-items">

<!--HOT COFFEE 1-->
    <div class="coffee-item">
      <div class="coffee-img"></div>
      <div class="coffee-item-content">
        <h3>Classic Espresso</h3>
        <p>Rich and intense shot of pure coffee goodness.</p>
        <div class="price">$2.50</div>
      </div>
      <button class="order-btn" onclick="addToCart('Classic Espresso', 0.00)">Order Now</button>
    </div>

<!--HOT COFFEE 2-->
    <div class="coffee-item">
      <div class="coffee-img"></div>
      <div class="coffee-item-content">
        <h3>Caramel Latte</h3>
        <p>Smooth espresso with steamed milk and caramel.</p>
        <div class="price">$4.25</div>
      </div>
      <button class="order-btn" onclick="addToCart('Caramel Latte', 4.25)">Order Now</button>
    </div>

<!--HOT COFFEE 3-->
    <div class="coffee-item">
      <div class="coffee-img"></div>
      <div class="coffee-item-content">
        <h3>Mocha</h3>
        <p>Espresso with chocolate and steamed milk.</p>
        <div class="price">$4.50</div>
      </div>
      <button class="order-btn" onclick="addToCart('Mocha', 4.50)">Order Now</button>
    </div>
  </div>
</section>

<!--COLD COFFEE MENU-->
<section class="menu-section">
  <h2>Cold Coffee</h2>
  <div class="coffee-items">

<!--COLD COFFEE 1-->
    <div class="coffee-item">
      <div class="coffee-img"></div>
      <div class="coffee-item-content">
        <h3>Iced Americano</h3>
        <p>Chilled espresso with cold water.</p>
        <div class="price">$3.75</div>
      </div>
      <button class="order-btn" onclick="addToCart('Iced Americano', 3.75)">Order Now</button>
    </div>

<!--COLD COFFEE 2-->
    <div class="coffee-item">
      <div class="coffee-img"></div>
      <div class="coffee-item-content">
        <h3>Cold Brew</h3>
        <p>Slow-steeped for 12 hours for smooth flavor.</p>
        <div class="price">$4.50</div>
      </div>
      <button class="order-btn" onclick="addToCart('Cold Brew', 4.50)">Order Now</button>
    </div>

<!--COLD COFFEE 3-->
    <div class="coffee-item">
      <div class="coffee-img"></div>
      <div class="coffee-item-content">
        <h3>Vanilla Frappuccino</h3>
        <p>Blended coffee with vanilla and ice.</p>
        <div class="price">$5.25</div>
      </div>
      <button class="order-btn" onclick="addToCart('Vanilla Frappuccino', 5.25)">Order Now</button>
    </div>
  </div>
</section>

<!--LIMITED EDITION COFFEE MENU-->
<section class="menu-section">
  <h2>Limited Edition</h2>
  <div class="coffee-items">

<!--LIMITED EDITION 1-->
    <div class="coffee-item">
      <div class="coffee-img"></div>
      <div class="coffee-item-content">
        <h3>Pumpkin Spice Latte</h3>
        <p>Seasonal favorite with pumpkin and spices.</p>
        <div class="price">$5.50</div>
      </div>
      <button class="order-btn" onclick="addToCart('Pumpkin Spice Latte', 5.50)">Order Now</button>
    </div>

<!--LIMITED EDITION 2-->
    <div class="coffee-item">
      <div class="coffee-img"></div>
      <div class="coffee-item-content">
        <h3>Maple Pecan Cold Brew</h3>
        <p>Cold brew infused with maple and pecan flavors.</p>
        <div class="price">$5.75</div>
      </div>
      <button class="order-btn" onclick="addToCart('Maple Pecan Cold Brew', 5.75)">Order Now</button>
    </div>

<!--LIMITED EDITION 3-->
    <div class="coffee-item">
      <div class="coffee-img"></div>
      <div class="coffee-item-content">
        <h3>Gingerbread Macchiato</h3>
        <p>Holiday special with gingerbread spices.</p>
        <div class="price">$5.50</div>
      </div>
      <button class="order-btn" onclick="addToCart('Gingerbread Macchiato', 5.50)">Order Now</button>
    </div>
  </div>
</section>

<!--Order History-->
<section class="order-history-section" id="orderHistorySection">
  <h2>Order History</h2>
  <div class="order-history-list" id="orderHistoryList">
    <div class="order-history-empty" id="orderHistoryEmpty">You haven't placed any orders yet.</div>
  </div>
</section>

<section class="delivery-section">
  <h2>Delivery Options</h2>
  <form class="delivery-form" id="deliveryForm">
    <input type="text" placeholder="Delivery Address" required>
    <input type="text" placeholder="Phone Number" required>
    <textarea placeholder="Special Instructions" rows="2"></textarea>
    <button type="submit">Save Delivery Details</button>
  </form>
</section>
</div>

<!--Log In-->
<div id="loginModal" class="modal">
  <div class="modal-content">
    <h2>Log In</h2>
    <form id="loginForm">
      <div class="form-group">
        <label for="loginEmail">Email</label>
        <input type="email" id="loginEmail" required>
      </div>

      <div class="form-group">
        <label for="loginPassword">Password</label>
        <input type="password" id="loginPassword" required>
      </div>

      <div class="form-buttons">
        <button type="button" class="cta-button close-modal" onclick="closeModal('loginModal')">Cancel</button>
        <button type="submit" class="cta-button">Log In</button>
      </div>
    </form>
  </div>
</div>

<!--Sign Up-->
<div id="signupModal" class="modal">
  <div class="modal-content">
    <h2>Sign Up</h2>
    <form id="signupForm">
      <div class="form-group">
        <label for="signupName">Name</label>
        <input type="text" id="signupName" required>
      </div>
      <div class="form-group">
        <label for="signupEmail">Email</label>
        <input type="email" id="signupEmail" required>
      </div>
      <div class="form-group">
        <label for="signupPhone">Phone Number</label>
        <input type="tel" id="signupPhone" required>
      </div>
      <div class="form-group">
        <label for="signupAddress">Address</label>
        <input type="text" id="signupAddress" required>
      </div>
      <div class="form-group">
        <label for="signupPassword">Password</label>
        <input type="password" id="signupPassword" required>
      </div>

      <div class="form-buttons">
        <button type="button" class="cta-button close-modal" onclick="closeModal('signupModal')">Cancel</button>
        <button type="submit" class="cta-button">Sign Up</button>
      </div>
    </form>
  </div>
</div>

<!--Order Added-->
<div class="toast" id="toast">Item added to your Orders.</div>

<!--Purchase Confirmation-->
<div id="purchaseModal" class="modal purchase-modal">
  <div class="modal-content">
    <h3>Thank You for Your Order!</h3>
    <p>Your coffee is being prepared and will be delivered soon.</p>
    <div class="purchase-details" id="purchaseDetails">
      </div>
      <button class="cta-button" onclick="closeModal('purchaseModal')">Continue Order</button>
  </div>
</div>

<!--Order Details-->
<div id="orderDetailsModal" class="modal order-details-modal">
  <div class="modal-content">
    <h3>Order Details</h3>
    <div id="orderDetailsContent">
      </div>
    <button class="cta-button" onclick="closeModal('orderDetailsModal')">Close</button>
  </div>
</div>

<script>
// Simple user management
let currentUser = null;
let deliveryAddress = "";
let deliveryPhone = "";
let deliveryInstructions = "";

//Orders
let cart = [];

//Order History
let orderHistory = [];

//Form Handling
document.getElementById('loginForm').addEventListener('submit', function(e) {
  e.preventDefault();
  const email = document.getElementById('loginEmail').value;
  const password = document.getElementById('loginPassword').value;

  // Simple validation (In a real app, this would connect to a backend)
if (email && password) {
  currentUser = {
    email: email,
    name: email.split('@')[0], // Just use part of email as name
    address: "",
    phone: ""
  };

  //Add some sample order history for demo purposes
  generateSampleOrderHistory();

  login();
  closeModal('loginModal');
}
});

document.getElementById('signupForm').addEventListener('submit', function(e) {
  e.preventDefault();
  const name = document.getElementById('signupName').value;
  const email = document.getElementById('signupEmail').value;
  const phone = document.getElementById('signupPhone').value;
  const address = document.getElementById('signupAddress').value;
  const password = document.getElementById('signupPassword').value;

  // Simple validation (In a real app, this would connect to a backend)
  if (name && email && phone && address && password) {
    currentUser = {
      name: name,
      email: email,
      phone: phone,
      address: address
    };

    // Pre-fill delivery details with user's address and phone
    deliveryAddress = address;
    deliveryPhone = phone;

    login();
    closeModal('signupModal');
  }
});

document.getElementById('deliveryForm').addEventListener('submit', function(e) {
  e.preventDefault();
  const inputs = this.querySelectorAll('input[type="text"], textarea');
  deliveryAddress = inputs[0].value;
  deliveryPhone = inputs[1].value;
  deliveryInstructions = inputs[2].value;

  // Show a nicer notification
  const button = this.querySelector('button');
  const originalText = button.textContent;
  button.textContent = 'Saved!';
  button.style.backgroundColor = '#4CAF50';

  setTimeout(() => {
    button.textContent = originalText;
    button.style.backgroundColor = '';
  }, 2000);
});

// Modal functions with smooth transitions
function openModal(modalId) {
  const modal = document.getElementById(modalId);
  modal.style.display = 'flex';

  // Trigger reflow to ensure transition works
  void modal.offsetWidth;

  modal.classList.add('active');
}

function closeModal(modalId) {
  const modal = document.getElementById(modalId);
  modal.classList.remove('active');

  // Wait for transition to complete before hiding
  setTimeout(() => {
    modal.style.display = 'none';
  }, 300);
}

// Login/logout functions with smooth transitions
function login() {
  const homepage = document.getElementById('homepage');
  const app = document.getElementById('app');

//Fade out homepage
homepage.style.opacity = '0';

setTimeout(() => {
    homepage.style.display = 'none';
    app.style.display = 'block';

    //Trigger reflow
    void app.offsetWidth;

    //Fade in app
    app.classList.add('active');
    document.getElementById('username').textContent = currentUser.name;

//Animate Sections sequentially
const sections = document.querySelectorAll('.menu-section, .delivery-section, .order-history-section');
sections.forEach((section, index) => {
  setTimeout(() => {
    section.classList.add('active');
  }, 200 * (index + 1));
});

// If user has address and phone from signup, pre-fill the delivery form
if (currentUser.address && currentUser.phone) {
  const deliveryForm = document.getElementById('deliveryForm');
  deliveryForm.querySelector('input:nth-child(1)').value = currentUser.address;
  deliveryForm.querySelector('input:nth-child(2)').value = currentUser.phone;
}

  //Update order history
  updateOrderHistoryDisplay();
  }, 500);
}

function logout() {
  const homepage = document.getElementById('homepage');
  const app = document.getElementById('app');

  //Fade out app
  app.classList.remove('active');

  setTimeout(() => {
    app.style.display = 'none';
    homepage.style.display = 'block';

    // Trigger reflow
    void homepage.offsetWidth;

    // Fade in homepage
    homepage.style.opacity = '1';
    currentUser = null;

    // Clear cart and order history on logout
    cart = [];
    orderHistory = [];
    updateCartDisplay();
  }, 500);
}

// Shopping cart functions
function addToCart(coffeeName, price) {
  if (!deliveryAddress) {
    // Highlight delivery section if not filled
    const deliverySection = document.querySelector('.delivery-section');
    deliverySection.style.boxShadow = '0 0 3px rgba(255, 87, 34, 0.5)';

    setTimeout(() => {
      deliverySection.style.boxShadow = '';
    }, 2000);

    alert('Please set your delivery details first!');
    return;
  }

  // Check if item already in cart
  const existingItem = cart.find(item => item.name === coffeeName);

  if (existingItem) {
    existingItem.quantity += 1;
  } else {
    cart.push({
      name: coffeeName,
      price: price,
      quantity: 1
    });
  }

  // Update cart display
  updateCartDisplay();

  // Show toast notification
  showToast(`${coffeeName} added to cart!`);
}

function updateCartDisplay() {
  // Update order count in button
  const myOrdersBtn = document.querySelector('.my-orders-btn');
  const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
  myOrdersBtn.textContent = `My Orders (${totalItems})`;

  //Update order Items
  const orderItems = document.getElementById('orderItems');

  if (cart.length === 0) {
    orderItems.innerHTML = '<div class="empty-orders">Your order list is empty</div>';
  } else {
    orderItems.innerHTML = '';

      cart.forEach((item, index) => {
      const orderItem = document.createElement('div');
      orderItem.className = 'order-item';

      orderItem.innerHTML = `
        <div class="order-item-info">
          <div class="order-item-name">${item.name}</div>
          <div class="order-item-price">$${item.price.toFixed(2)}</div>
        </div>
        <div class="order-item-quantity">
          <button class="quantity-btn" onclick="decreaseQuantity(${index})">-</button>
          <span class="order-quantity">${item.quantity}</span>
          <button class="quantity-btn" onclick="increaseQuantity(${index})">+</button>
        </div>
      `;

      orderItems.appendChild(orderItem);
    });
  }

  // Update Orders Total
  const ordersTotal = document.getElementById('ordersTotal');
    const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    ordersTotal.textContent = `$${total.toFixed(2)}`;
  }

  function increaseQuantity(index) {
  cart[index].quantity += 1;
  updateCartDisplay();
}

function decreaseQuantity(index) {
  if (cart[index].quantity > 1) {
    cart[index].quantity -= 1;
  } else {
    cart.splice(index, 1);
  }
  updateCartDisplay();
}

function clearCart() {
  cart = [];
  updateCartDisplay();
  closeOrders();
}

function toggleOrders() {
  const ordersDropdown = document.getElementById('ordersDropdown');
  ordersDropdown.classList.toggle('active');
}

function closeOrders() {
  const ordersDropdown = document.getElementById('ordersDropdown');
  ordersDropdown.classList.remove('active');
}

function showToast(message) {
  const toast = document.getElementById('toast');
  toast.textContent = message;
  toast.classList.add('active');

  setTimeout(() => {
    toast.classList.remove('active');
  }, 2000);
}

function purchaseItems() {
  if (cart.length === 0) {
    showToast('Your order list is empty!');
    return;
  }

  const purchaseDetails = document.getElementById('purchaseDetails');
  const total = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);

  let detailsHTML = '';
  
  cart.forEach(item => {
    detailsHTML += `
      <div class="purchase-item">
        <span>${item.quantity}x ${item.name}</span>
        <span>$${(item.price * item.quantity).toFixed(2)}</span>
      </div>
    `;
  });

  detailsHTML += `
    <div class="purchase-total">
      <span>Total:</span>
      <span>$${total.toFixed(2)}</span>
    </div>
    <p><strong>Delivery to:</strong> ${deliveryAddress}</p>
    <p><strong>Phone:</strong> ${deliveryPhone}</p>
    <p><strong>Instructions:</strong> ${deliveryInstructions || 'None'}</p>
    <p><strong>Estimated delivery:</strong> 30-45 minutes</p>
  `;

  purchaseDetails.innerHTML = detailsHTML;

  // Add to order history
  const newOrder = {
    id: generateOrderId(),
    date: new Date(),
    items: [...cart],
    total: total,
    address: deliveryAddress,
    phone: deliveryPhone,
    instructions: deliveryInstructions,
    status: 'processing'
  };
 
  orderHistory.unshift(newOrder);
  updateOrderHistoryDisplay();

  //Close Orders
  closeOrders()
  openModal('purchaseModal');

  //Clear Orders after purchase
  cart = [];
  updateCartDisplay();
}

// Order history functions
function generateOrderId() {
  return 'ORD-' + Math.random().toString(36).substr(2, 9).toUpperCase();
}

function formatDate(date) {
  const options = { year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' };
  return new Date(date).toLocaleDateString('en-US', options);
}

function updateOrderHistoryDisplay() {
  const orderHistoryList = document.getElementById('orderHistoryList');
  const orderHistoryEmpty = document.getElementById('orderHistoryEmpty');

  if (orderHistory.length === 0) {
    orderHistoryEmpty.style.display = 'block';
    orderHistoryList.innerHTML = '';
    orderHistoryList.appendChild(orderHistoryEmpty);
    return;
  }

  orderHistoryEmpty.style.display = 'none';
  orderHistoryList.innerHTML = '';

  orderHistory.forEach((order, index) => {
    const orderItem = document.createElement('div');
    orderItem.className = 'order-history-item';

    // Get first 2 items to display
    const displayItems = order.items.slice(0, 2);
    const remainingCount = Math.max(0, order.items.length - 2);

    let itemsHTML = '';
    displayItems.forEach(item => {
      itemsHTML += `
        <div class="order-history-product">
          <span class="order-history-product-name">${item.name}</span>
          <span class="order-history-quantity">x${item.quantity}</span>
          <span class="order-history-price">$${(item.price * item.quantity).toFixed(2)}</span>
        </div>
      `;
    });

    if (remainingCount > 0) {
      itemsHTML += `<div class="order-history-product">
          <span class="order-history-product-name">+ ${remainingCount} more item${remainingCount > 1 ? 's' : ''}</span>
        </div>
      `;
    }

    const statusClass = order.status === 'delivered' ? 'status-delivered' : 'status-processing';

    orderItem.innerHTML = `
      <div class="order-history-header">
        <span class="order-history-id">${order.id}</span>
        <span class="order-history-date">${formatDate(order.date)}</span>
      </div>
      
      <div class="order-history-details">
        ${itemsHTML}
        <div class="order-history-total">
          <span>Total:</span>
          <span>$${order.total.toFixed(2)}</span>
        </div>
      </div>

      <div class="order-history-address">
        Delivered to: ${order.address}
      </div>
      <span class="order-history-status ${statusClass}">
        ${order.status.charAt(0).toUpperCase() + order.status.slice(1)}
      </span>
      <div class="order-history-actions">
        <button class="view-details-btn" onclick="viewOrderDetail(${index})">View Details</button>
        <button class="reorder-btn" onclick="reorderItems(${index})">Reorder</button>
      </div>
    `;

    orderHistoryList.appendChild(orderItem);
  });
}

function viewOrderDetail(index) {
  const order = orderHistory[index];
  const orderDetailsContent = document.getElementById('orderDetailsContent');

  let itemsHTML = '';
  order.items.forEach(item => {
    itemsHTML += `
      <div class="order-details-product">
        <div class="order-details-product-info">
          <div class="order-details-product-name">${item.name}</div>
          <div class="order-details-product-price">$${item.price.toFixed(2)} each</div>
        </div>
        <div class="order-details-product-quantity">x${item.quantity}</div>
        <div class="order-details-product-total">$${(item.price * item.quantity).toFixed(2)}</div>
      </div>
    `;
  });

  const statusClass = order.status === 'delivered' ? 'status-delivered' : 'status-processing';


  //DITO (order.status)
  orderDetailsContent.innerHTML = `
    <div class="order-details-info">
      <p><span>Order ID:</span> <span>${order.id}</span></p>
      <p><span>Date:</span> <span>${formatDate(order.date)}</span></p>
      <p><span>Status:</span> <span class="order-history-status ${statusClass}">${order.status.charAt(0).toUpperCase() + order.status.slice(1)}</span></p>
    </div> 
     
    <div class="order-details-products">
      <h4>Items</h4>
      ${itemsHTML}
      <div class="order-details-total">
        <span>Total:</span>
        <span>$${order.total.toFixed(2)}</span>
      </div>
    </div>
    <div class="order-details-address">
      <h4>Delivery Information</h4>
      <p><strong>Address:</strong> ${order.address}</p>
      <p><strong>Phone:</strong> ${order.phone}</p>
      <p><strong>Instructions:</strong> ${order.instructions || 'None'}</p>
    </div>
  `;
  openModal('orderDetailsModal');
}

function reorderItems(index) {
  const order = orderHistory[index];

  // Clear current cart and add items from the order
  cart = order.items.map(item => ({ ...item }));

  // Update cart display
  updateCartDisplay();

  // Show toast notification
  showToast('Items added to your order!');

  // Open orders dropdown
  toggleOrders();
}

// Generate sample order history for demo purposes
function generateSampleOrderHistory() {
  const now = new Date();

  // Order from 2 days ago (delivered)
  const twoDaysAgo = new Date(now);
  twoDaysAgo.setDate(now.getDate() - 2);

  orderHistory = [
    {
      id: 'ORD-87X9C2PSE',
      date: twoDaysAgo,
      items: [
        { name: 'Classic Espresso', price: 3.50, quantity: 2 },
        { name: 'Caramel Latte', price: 4.25, quantity: 1 }
      ],
      total: 11.25,
      address: '123 Coffee St, Brewville',
      phone: '555-123-4567',
      instructions: 'Please leave at door',
      status: 'delivered'
    },

    {
      id: 'ORD-45R3T7WQK',
      date: new Date(now.setDate(now.getDate() - 5)),
      items: [
        { name: 'Cold Brew', price: 4.50, quantity: 1 },
        { name: 'Vanilla Frappuccino', price: 5.25, quantity: 2 },
        { name: 'Mocha', price: 4.50, quantity: 1 }
      ],
      total: 19.50,
      address: '456 Elm Ave, Coffee Creek',
      phone: '555-987-6543',
      instructions: '',
      status: 'delivered'
    },

    {
      id: 'ORD-D2FGW8JIL',
      date: new Date(now.setDate(now.getDate() - 12)),
      items: [
        { name: 'Pumpkin Spice Latte', price: 5.50, quantity: 3 },
        { name: 'Classic Espresso', price: 3.50, quantity: 1 }
      ],
      total: 20.00,
      address: '789 Oak St, Latteville',
      phone: '555-111-2222',
      instructions: 'Extra whipped cream please',
      status: 'delivered'
    }
  ];
}

// Close modals when clicking outside
window.onclick = function(event) {
  const modals = document.getElementsByClassName('modal');
  for (let i = 0; i < modals.length; i++) {
    if (event.target === modals[i]) {
      closeModal(modals[i].id);
    }
  }

  // Don't close orders when clicking inside it
  if (event.target.closest('.orders-dropdown') === null &&
      event.target.closest('.my-orders-btn') === null) {
    closeOrders();
  }
}

// Add smooth scrolling for all links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function (e) {
    e.preventDefault();
    document.querySelector(this.getAttribute('href')).scrollIntoView({
      behavior: 'smooth'
    });
  });
});

// Initialize the My Orders button text
document.addEventListener('DOMContentLoaded', function() {
  const myOrdersBtn = document.querySelector('.my-orders-btn');
  myOrdersBtn.textContent = 'My Orders (0)';
});
 
</script>
</body>
</html>