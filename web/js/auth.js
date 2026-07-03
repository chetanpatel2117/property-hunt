const AUTH_API_LOGIN = 'backend/login.php';
const AUTH_API_REGISTER = 'backend/register.php';
const AUTH_STORAGE_KEY = 'propertyHuntUser';
const AUTH_LOGGED_IN_KEY = 'propertyHuntLoggedIn';

function getCurrentUser() {
  const raw = localStorage.getItem(AUTH_STORAGE_KEY);
  if (!raw) return null;
  try {
    return JSON.parse(raw);
  } catch (error) {
    localStorage.removeItem(AUTH_STORAGE_KEY);
    return null;
  }
}

function isLoggedIn() {
  return localStorage.getItem(AUTH_LOGGED_IN_KEY) === 'true';
}

function setCurrentUser(user) {
  if (user && user.email) {
    localStorage.setItem(AUTH_STORAGE_KEY, JSON.stringify(user));
    localStorage.setItem(AUTH_LOGGED_IN_KEY, 'true');
    localStorage.setItem('userEmail', user.email);
    localStorage.setItem('userName', user.name || '');
    localStorage.setItem('userPhone', user.phone || '');
    if (user.avatar_url) {
      localStorage.setItem('userAvatar', user.avatar_url);
    }
  } else {
    localStorage.removeItem(AUTH_STORAGE_KEY);
    localStorage.setItem(AUTH_LOGGED_IN_KEY, 'false');
    localStorage.removeItem('userEmail');
    localStorage.removeItem('userName');
    localStorage.removeItem('userPhone');
    localStorage.removeItem('userAvatar');
  }
}

function clearAuth() {
  setCurrentUser(null);
}

function getCurrentUserEmail() {
  const currentUser = getCurrentUser();
  return currentUser?.email || localStorage.getItem('userEmail') || '';
}

function showAuthMessage(elementId, message, type = 'error') {
  const el = document.getElementById(elementId);
  if (!el) {
    console[type === 'error' ? 'error' : 'log'](message);
    return;
  }

  el.textContent = message;
  el.style.display = 'block';
  el.style.color = type === 'success' ? '#065f46' : type === 'warning' ? '#92400e' : '#991b1b';
  el.style.backgroundColor = type === 'success' ? '#d1fae5' : type === 'warning' ? '#fef3c7' : '#fee2e2';
  el.style.border = type === 'success' ? '1px solid #6ee7b7' : type === 'warning' ? '1px solid #fbbf24' : '1px solid #fca5a5';
  el.style.borderRadius = '10px';
  el.style.padding = '10px 14px';
  el.style.marginBottom = '14px';
}

function hideAuthMessage(elementId) {
  const el = document.getElementById(elementId);
  if (!el) return;
  el.style.display = 'none';
  el.textContent = '';
}

async function handleLogin(event) {
  if (event) event.preventDefault();
  hideAuthMessage('loginMessage');

  const email = document.getElementById('loginEmail')?.value.trim();
  const password = document.getElementById('loginPassword')?.value || '';

  if (!email || !password) {
    showAuthMessage('loginMessage', 'Please enter both email and password.');
    return;
  }

  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    showAuthMessage('loginMessage', 'Enter a valid email address.');
    return;
  }

  try {
    const response = await fetch(AUTH_API_LOGIN, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ email, password }),
    });

    const data = await response.json();
    if (data.success) {
      setCurrentUser(data.user);
      const redirect = localStorage.getItem('loginRedirect') || 'index.html';
      localStorage.removeItem('loginRedirect');
      window.location.href = redirect;
      return;
    }

    showAuthMessage('loginMessage', data.message || 'Login failed.');
  } catch (error) {
    console.error('Login error:', error);
    showAuthMessage('loginMessage', 'Unable to login right now. Please try again later.');
  }
}

async function handleRegister(event) {
  if (event) event.preventDefault();
  hideAuthMessage('regMessage');

  const name = document.getElementById('name')?.value.trim();
  const email = document.getElementById('email')?.value.trim();
  const phone = document.getElementById('phone')?.value.trim();
  const password = document.getElementById('password')?.value || '';
  const confirm = document.getElementById('confirm')?.value || '';

  if (!name || !email || !password || !confirm) {
    showAuthMessage('regMessage', 'Please fill in all required fields.');
    return;
  }

  if (name.length < 2) {
    showAuthMessage('regMessage', 'Name must be at least 2 characters.');
    return;
  }

  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    showAuthMessage('regMessage', 'Enter a valid email address.');
    return;
  }

  if (password.length < 6) {
    showAuthMessage('regMessage', 'Password must be at least 6 characters.');
    return;
  }

  if (password !== confirm) {
    showAuthMessage('regMessage', 'Passwords do not match.');
    return;
  }

  if (phone && !/^\d{10}$/.test(phone)) {
    showAuthMessage('regMessage', 'Phone number must be 10 digits.');
    return;
  }

  try {
    const response = await fetch(AUTH_API_REGISTER, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ name, email, phone, password, confirm }),
    });

    const data = await response.json();
    if (data.success) {
      showAuthMessage('regMessage', 'Account created successfully. Redirecting to login...', 'success');
      setTimeout(() => {
        window.location.href = 'login.html';
      }, 1500);
      return;
    }

    showAuthMessage('regMessage', data.message || 'Registration failed.');
  } catch (error) {
    console.error('Register error:', error);
    showAuthMessage('regMessage', 'Unable to register right now. Please try again later.');
  }
}

function logout(redirectTo = 'index.html') {
  clearAuth();
  const currentPage = window.location.pathname.split('/').pop();
  if (currentPage === 'login.html' || currentPage === 'register.html') {
    window.location.reload();
    return;
  }

  window.location.href = redirectTo;
}

function displayUserProfile() {
  const user = getCurrentUser() || {};
  window.user = user;

  const setValue = (id, value) => {
    const el = document.getElementById(id);
    if (!el) return;
    if ('value' in el) {
      el.value = value || '';
    } else {
      el.textContent = value || '';
    }
  };

  setValue('profileNameDisplay', user.name || '');
  setValue('profileEmailDisplay', user.email || '');
  setValue('profilePhoneDisplay', user.phone || '');
  setValue('profileFullName', user.name || '');
  setValue('profileEmail', user.email || '');
  setValue('profilePhone', user.phone || '');

  const avatarEls = document.querySelectorAll('[id^="profileAvatar"], #profileBtn');
  if (user.avatar_url) {
    avatarEls.forEach(el => {
      if (el) {
        el.style.backgroundImage = `url('${user.avatar_url}')`;
      }
    });
  }

  return user;
}

function updateAuthNav() {
  const user = getCurrentUser();
  const navButtons = document.querySelectorAll('#navLoginLink');

  navButtons.forEach(button => {
    if (!button) return;
    if (user) {
      button.textContent = 'Logout';
      button.onclick = function (event) {
        if (event) event.preventDefault();
        logout();
      };
    } else {
      button.textContent = 'Login';
      button.onclick = function (event) {
        if (event) event.preventDefault();
        localStorage.setItem('loginRedirect', window.location.href);
        window.location.href = 'login.html';
      };
    }
  });
}

function ensureAuthGlobals() {
  window.getCurrentUser = getCurrentUser;
  window.isLoggedIn = isLoggedIn;
  window.logout = logout;
  window.displayUserProfile = displayUserProfile;
  window.handleLogin = handleLogin;
  window.handleRegister = handleRegister;
}

ensureAuthGlobals();

document.addEventListener('DOMContentLoaded', () => {
  updateAuthNav();
  displayUserProfile();

  const loginForm = document.getElementById('loginForm');
  if (loginForm) {
    loginForm.addEventListener('submit', handleLogin);
  }

  const registerForm = document.getElementById('registrationForm');
  if (registerForm) {
    registerForm.addEventListener('submit', handleRegister);
  }
});
