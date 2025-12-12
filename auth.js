// Authentication Functions - Updated for Database

/**
 * Display a message in the message container
 * @param {string} msg - The message to display
 * @param {string} type - Type of message: 'info', 'error', 'success'
 */
function showMessage(msg, type = 'info') {
  // prefer page-specific element
  const loginEl = document.getElementById('loginMessage');
  const regEl = document.getElementById('regMessage');
  const el = regEl || loginEl;
  if (!el) return;

  // Allow basic HTML in messages (use carefully)
  el.innerHTML = msg;

  // Styling per type
  el.style.display = 'block';
  el.style.padding = '0.6rem 0.8rem';
  el.style.borderRadius = '0.5rem';
  el.style.fontSize = '0.95rem';
  el.style.marginBottom = '0.5rem';
  el.style.whiteSpace = 'pre-wrap';
  el.style.wordBreak = 'break-word';

  if (type === 'error') {
    el.style.background = '#FFE9EC';
    el.style.color = '#6b0216';
    el.style.border = '1px solid #ffb4c6';
  } else if (type === 'success') {
    el.style.background = '#E8FFEF';
    el.style.color = '#064e2a';
    el.style.border = '1px solid #b7ffce';
  } else {
    el.style.background = 'rgba(0,0,0,0.04)';
    el.style.color = '#111318';
    el.style.border = '1px solid rgba(0,0,0,0.06)';
  }

  // Auto-hide after 5 seconds (clear any previous timer)
  if (el._hideTimer) clearTimeout(el._hideTimer);
  el._hideTimer = setTimeout(() => {
    el.style.display = 'none';
  }, 5000);
}

/**
 * Handle registration form submission
 * @param {Event} e - The form submission event
 */
async function handleRegister(e) {
  e.preventDefault();
  const form = document.getElementById('registrationForm');

  if (!form.checkValidity()) {
    form.reportValidity();
    return;
  }

  const name = document.getElementById('name').value.trim();
  const email = document.getElementById('email').value.trim().toLowerCase();
  const phone = (document.getElementById('phone') ? document.getElementById('phone').value.trim() : '');
  const password = document.getElementById('password').value;
  const confirm = document.getElementById('confirm').value;

  try {
    const response = await fetch('register.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ name, email, phone, password, confirm })
    });

    const text = await response.text();
    let data;
    try {
      data = JSON.parse(text);
    } catch (err) {
      showMessage('❗ Server response not JSON: ' + (text || '(empty response)'), 'error');
      return;
    }

    if (data.success) {
      showMessage('✅ ' + data.message, 'success');
      setTimeout(() => {
        window.location.href = 'login page.html';
      }, 1500);
    } else {
      showMessage('❗ ' + data.message, 'error');
    }
  } catch (error) {
    showMessage('❗ Registration failed: ' + error.message, 'error');
  }
}

/**
 * Handle login form submission
 * @param {Event} e - The form submission event
 */
async function handleLogin(e) {
  e.preventDefault();
  const form = document.getElementById('loginForm');

  if (!form.checkValidity()) {
    form.reportValidity();
    return;
  }

  const email = document.getElementById('loginEmail').value.trim().toLowerCase();
  const password = document.getElementById('loginPassword').value;

  try {
    const response = await fetch('login.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ email, password })
    });

    const text = await response.text();
    let data;
    try {
      data = JSON.parse(text);
    } catch (err) {
      showMessage('❗ Server response not JSON: ' + (text || '(empty response)'), 'error');
      return;
    }

    if (data.success) {
      showMessage('✅ ' + data.message, 'success');
      localStorage.setItem('loggedInUser', JSON.stringify(data.user));
      setTimeout(() => {
        window.location.href = 'daksh.html';
      }, 1500);
    } else {
      showMessage('❗ ' + data.message, 'error');
    }
  } catch (error) {
    showMessage('❗ Login failed: ' + error.message, 'error');
  }
}

/**
 * Check if user is logged in
 * @returns {boolean} True if user is logged in
 */
function isLoggedIn() {
  return localStorage.getItem('loggedInUser') !== null;
}

/**
 * Get current logged-in user
 * @returns {Object|null} User object or null
 */
function getCurrentUser() {
  const user = localStorage.getItem('loggedInUser');
  return user ? JSON.parse(user) : null;
}

/**
 * Logout user
 */
function login() {
  window.location.href = 'login page.html';
}
function logout() {
  localStorage.removeItem('loggedInUser');
  window.location.href = 'login page.html';
}
