const CART_API_URL = 'backend/api_cart.php';

function getCartUserEmail() {
  return getCurrentUser()?.email || localStorage.getItem('userEmail') || '';
}

function showCartToast(message, type = 'info') {
  if (typeof showNotification === 'function') {
    showNotification(message, type);
    return;
  }

  if (type === 'error') {
    alert(message);
  } else if (type === 'warning') {
    console.warn(message);
  } else {
    console.log(message);
  }
}

async function addToCart(item, button) {
  const userEmail = getCartUserEmail();
  if (!userEmail) {
    localStorage.setItem('loginRedirect', window.location.href);
    window.location.href = 'login.html';
    return;
  }

  const property_id = parseInt(item.property_id || item.id || 0, 10);
  const price = parseFloat(item.price || 0);
  const quantity = parseInt(item.quantity || 1, 10) || 1;

  if (property_id <= 0 || price <= 0) {
    showCartToast('Unable to add invalid property to cart.', 'error');
    return;
  }

  if (button && typeof button !== 'boolean') {
    button.disabled = true;
  }

  const body = new URLSearchParams();
  body.append('action', 'add');
  body.append('user_email', userEmail);
  body.append('property_id', property_id);
  body.append('price', price);
  body.append('quantity', quantity);

  try {
    const response = await fetch(CART_API_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: body.toString(),
    });
    const data = await response.json();

    if (data.success) {
      showCartToast('Added to cart', 'success');
      updateCartCount();
    } else {
      showCartToast(data.error || data.message || 'Failed to add item to cart.', 'error');
    }
  } catch (error) {
    console.error('Cart error:', error);
    showCartToast('Unable to add item to cart. Please try again.', 'error');
  } finally {
    if (button && typeof button !== 'boolean') {
      setTimeout(() => { button.disabled = false; }, 250);
    }
  }
}

async function buyNow(item, button) {
  const userEmail = getCartUserEmail();
  if (!userEmail) {
    localStorage.setItem('loginRedirect', window.location.href);
    window.location.href = 'login.html';
    return;
  }

  await addToCart(item, button);
  window.location.href = 'checkout.html';
}

async function updateCartCount() {
  const badge = document.getElementById('cartBadge');
  if (!badge) return;

  const userEmail = getCartUserEmail();
  if (!userEmail) {
    badge.style.display = 'none';
    return;
  }

  try {
    const response = await fetch(`${CART_API_URL}?action=get&user_email=${encodeURIComponent(userEmail)}`);
    const data = await response.json();
    if (data.success) {
      const count = parseInt(data.count || data.total_items || 0, 10);
      badge.textContent = count;
      badge.style.display = count > 0 ? 'flex' : 'none';
    } else {
      badge.style.display = 'none';
    }
  } catch (error) {
    console.error('Cart count error:', error);
    badge.style.display = 'none';
  }
}

async function clearCart() {
  const userEmail = getCartUserEmail();
  if (!userEmail) {
    return;
  }

  const body = new URLSearchParams();
  body.append('action', 'clear');
  body.append('user_email', userEmail);

  try {
    await fetch(CART_API_URL, {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: body.toString(),
    });
  } catch (error) {
    console.error('Clear cart error:', error);
  }

  updateCartCount();
}

window.addToCart = addToCart;
window.buyNow = buyNow;
window.updateCartCount = updateCartCount;
window.clearCart = clearCart;

document.addEventListener('DOMContentLoaded', () => {
  updateCartCount();
});
