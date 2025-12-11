// assets/js/cart.js
$(document).ready(function () {
    updateCartCount(); // Initial load 

    // Add to Cart 
    $(document).on('click', '.add-to-cart-btn', function (e) {
        e.stopImmediatePropagation();   
        if ($(this).hasClass('adding')) return;  
        $(this).addClass('adding');

        const btn = $(this);
        const original = btn.find('.text');
        const loading = btn.find('.loading');
        const added = btn.find('.added');

        original.hide();
        loading.show();

        $.post('add_to_cart.php', {
            action: 'add',
            id: btn.data('id'),
            name: btn.data('name'),
            price: btn.data('price'),
            restaurantId: btn.data('restaurant-id'),
            branchId: btn.data('branch-id'),
            image: btn.data('image')
        }, function (res) {
            if (res.success) {
                updateCartCount(res.count);
                loading.hide();
                added.show();
                setTimeout(() => {
                    added.hide();
                    original.show();
                    btn.removeClass('adding');
                }, 1500);
            }
        }, 'json').fail(() => {
            alert('Error. Try again.');
            original.show();
            loading.hide();
            btn.removeClass('adding');
        });

        return false; 
    });

    // Quantity + / -
    $(document).on('click', '.quantity-btn.plus', function () {
        const id = $(this).data('id');
        const qty = parseInt($(this).siblings('.quantity').text()) + 1;
        updateQuantity(id, qty);
    });

    $(document).on('click', '.quantity-btn.minus', function () {
        const id = $(this).data('id');
        let qty = parseInt($(this).siblings('.quantity').text()) - 1;
        if (qty < 1) qty = 1;
        updateQuantity(id, qty);
    });

    // Remove item
    $(document).on('click', '.delete-btn', function () {
        if (confirm('Remove this item?')) {
            const id = $(this).data('id');
            $.post('add_to_cart.php', { action: 'remove', id: id }, function (res) {
                renderCart(res);
                updateSummary(res);
                updateCartCount(res.count);
            }, 'json');
        }
    });

    // Clear cart
    $(document).on('click', '#clearCartBtn', function () {
        if (confirm('Clear entire cart?')) {
            $.post('add_to_cart.php', { action: 'clear' }, function (res) {
                renderCart(res);
                updateSummary(res);
                updateCartCount(0);
            }, 'json');
        }
    });

    // Load cart on cart.php
    if ($('#cartItems').length) {
        loadCartItems();
    }
});

function loadCartItems() {
    $.get('add_to_cart.php?action=load', function (res) {
        renderCart(res);
        updateSummary(res);
        updateCartCount(res.count);
    }, 'json');
}

function renderCart(data) {
    const container = $('#cartItems');
    if (!data || data.is_empty || data.count === 0) {
        container.html(`
            <div class="empty-cart">
                <i class="fas fa-shopping-cart"></i>
                <h2>Your cart is empty</h2>
                <p>Browse restaurants and add delicious items!</p>
                <a href="index.php" class="btn-primary">Start Ordering</a>
            </div>
        `);
        $('.checkout-btn').prop('disabled', true);
        return;
    }

    let html = '';
    for (let id in data.items) {
        const item = data.items[id];
        html += `
        <article class="cart-item-card" data-id="${id}">
            <div class="item-image">
                <img src="${item.image}" alt="${item.name}" loading="lazy" />
            </div>
            <div class="item-details">
                <div class="item-info">
                    <h3 class="item-name">${item.name}</h3>
                </div>
                <div class="item-price">₦ ${parseFloat(item.price).toFixed(0)}</div>
            </div>
            <div class="item-actions">
                <button class="quantity-btn minus" data-id="${id}">−</button>
                <span class="quantity">${item.quantity}</span>
                <button class="quantity-btn plus" data-id="${id}">+</button>
                <button class="delete-btn" data-id="${id}"><i class="far fa-trash-can"></i></button>
            </div>
        </article>`;
    }
    html += `<button class="clear-cart-btn" id="clearCartBtn"><i class="far fa-trash-can"></i> Clear Cart</button>`;
    container.html(html);
    $('.checkout-btn').prop('disabled', false);
}

function updateSummary(data) {
    if (!data) return;
    $('.cart-header h1').text(`Your Cart (${data.count} items)`);
    $('.subtotal').text('₦ ' + data.subtotal);
    $('.delivery-fee').text('₦ ' + data.delivery);
    $('.service').text('₦ ' + data.service);
    $('.tax').text('₦ ' + data.tax);
    $('.total-price').text('₦ ' + data.total);
}

function updateQuantity(id, qty) {
    $.post('add_to_cart.php', {
        action: 'update_quantity',
        id: id,
        quantity: qty
    }, function (res) {
        renderCart(res);
        updateSummary(res);
        updateCartCount(res.count);
    }, 'json');
}

function updateCartCount(count = null) {
    if (count === null) {
        $.get('add_to_cart.php?action=load', function (res) {
            $('.cart-count').text(res.count || 0);
        }, 'json');
    } else {
        $('.cart-count').text(count || 0);
    }
}
