<?php
$error = Helper::flash('error');
$success = Helper::flash('success');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Sign In | M/S Oishi Enterprise CMS</title>
  <link rel="icon" type="image/svg+xml" href="<?= Helper::e(Helper::asset('assets/images/favicon.svg')) ?>" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    * {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    }

    .font-display {
      font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
    }

    body {
      margin: 0;
      min-height: 100vh;
      overflow-x: hidden;
      background-color: #c9862c;
    }

    /* Static full-bleed crisp backdrop (no movement) */
    .bg-scene {
      position: fixed;
      inset: 0;
      z-index: 0;
    }

    /* Subtle directional scrim: ensures crisp text legibility on upper-left & frames right login card */
    .bg-scrim {
      position: fixed;
      inset: 0;
      z-index: 1;
      pointer-events: none;
      background:
        radial-gradient(ellipse 55% 45% at 18% 18%, rgba(20, 12, 4, 0.34) 0%, rgba(20, 12, 4, 0) 100%),
        linear-gradient(90deg, rgba(24, 15, 6, 0.28) 0%, rgba(24, 15, 6, 0.05) 50%, rgba(24, 15, 6, 0.16) 100%);
    }

    /* Modern Frosted Glass Card */
    .glass-card {
      background: rgba(255, 255, 255, 0.90);
      backdrop-filter: blur(28px) saturate(180%);
      -webkit-backdrop-filter: blur(28px) saturate(180%);
      border: 1px solid rgba(255, 255, 255, 0.85);
      box-shadow:
        0 32px 70px -15px rgba(34, 20, 6, 0.36),
        0 12px 28px -8px rgba(34, 20, 6, 0.18),
        inset 0 1px 0 0 rgba(255, 255, 255, 0.98);
    }

    /* Modern icon-prefixed inputs */
    .modern-input {
      background: rgba(255, 255, 255, 0.96);
      border: 1.5px solid #e6ddd6;
      color: #181411;
      transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
    }

    .modern-input:hover {
      border-color: #c8aba2;
    }

    .modern-input:focus {
      outline: none;
      background: #ffffff;
      border-color: #7A1C32;
      box-shadow: 0 0 0 4px rgba(122, 28, 50, 0.11);
    }

    input:-webkit-autofill,
    input:-webkit-autofill:hover,
    input:-webkit-autofill:focus {
      -webkit-text-fill-color: #181411;
      -webkit-box-shadow: 0 0 0px 1000px #ffffff inset;
      transition: background-color 5000s ease-in-out 0s;
    }

    /* Premium Burgundy Gradient CTA */
    .btn-burgundy {
      background: linear-gradient(135deg, #8b1e38 0%, #6b1328 100%);
      box-shadow:
        0 12px 24px -6px rgba(122, 28, 50, 0.48),
        inset 0 1px 0 rgba(255, 255, 255, 0.22);
      transition: all 0.22s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .btn-burgundy:hover:not(:disabled) {
      background: linear-gradient(135deg, #9c2340 0%, #7a172f 100%);
      transform: translateY(-1px);
      box-shadow:
        0 16px 30px -6px rgba(122, 28, 50, 0.56),
        inset 0 1px 0 rgba(255, 255, 255, 0.28);
    }

    .btn-burgundy:active:not(:disabled) {
      transform: translateY(0);
    }

    @keyframes fadeUp {
      from {
        opacity: 0;
        transform: translateY(14px) scale(0.988);
      }
      to {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }

    .animate-card {
      animation: fadeUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }
  </style>
</head>
<body class="min-h-screen w-full flex items-center justify-center lg:justify-end p-4 sm:p-8 lg:pr-14 xl:pr-24 2xl:pr-32 selection:bg-[#7A1C32] selection:text-white">

  <!-- Static High-Resolution Background -->
  <div class="bg-scene">
    <img
      id="bgImage"
      src="<?= Helper::e(Helper::asset('assets/images/admin-login-bg.jpg')) ?>"
      alt="M/S Oishi Enterprise Infrastructure &amp; Logistics Backdrop"
      class="w-full h-full object-cover object-center select-none"
    />
  </div>

  <!-- Directional Scrim -->
  <div class="bg-scrim"></div>

  <!-- Upper-Left Brand & Modern Editorial Tagline (Desktop Only) -->
  <aside class="hidden lg:flex fixed top-[13%] xl:top-[15%] left-14 xl:left-20 z-10 flex-col gap-5 max-w-xl text-white pointer-events-none">
    <!-- Static Original Full Company Logo & Name (Borderless, Larger, Crisp) -->
    <img
      id="brandFullLogo"
      src="<?= Helper::e(Helper::asset('assets/images/logo-full.png')) ?>"
      alt="M/S Oishi Enterprise - 1st Class Govt. Contractor, All Kinds of Imports &amp; Local Purchase Supplier"
      class="h-20 xl:h-24 w-auto max-w-[540px] object-contain object-left select-none"
    />

    <!-- Modern Static Editorial Headline & Subtitle -->
    <div class="border-l-[3px] border-amber-300/90 pl-4">
      <p class="font-display text-[32px] xl:text-[38px] leading-[1.15] tracking-[-0.03em] drop-shadow-[0_3px_18px_rgba(0,0,0,0.5)]">
        <span class="block font-semibold text-white/95">Building Infrastructure.</span>
        <span class="block font-extrabold bg-gradient-to-r from-amber-200 via-white to-amber-100 bg-clip-text text-transparent">Powering Progress.</span>
      </p>
      <p class="mt-2.5 text-[11px] xl:text-[11.5px] text-amber-100/90 font-semibold uppercase tracking-[0.16em] whitespace-nowrap drop-shadow-[0_2px_10px_rgba(0,0,0,0.55)]">
        Civil Construction &middot; Electromechanical &middot; Institutional Supply
      </p>
    </div>
  </aside>

  <!-- Right-Aligned Modern Glassmorphic Login Card -->
  <main class="relative z-10 w-full max-w-[520px] animate-card">
    <div class="glass-card rounded-[26px] px-8 py-10 sm:px-12 sm:py-12">

      <!-- Brand & Title Header -->
      <header class="mb-8">
        <div class="flex items-center justify-between gap-3 mb-5">
          <img
            id="cardHeaderLogo"
            src="<?= Helper::e(Helper::asset('assets/images/logo-full.png')) ?>"
            alt="M/S Oishi Enterprise"
            class="h-10 sm:h-14 w-auto max-w-[185px] sm:max-w-[310px] object-contain object-left select-none"
          />
          <span class="inline-flex items-center gap-1.5 whitespace-nowrap shrink-0 rounded-full bg-[#f6f1ee] border border-[#e6dcd6] px-3 py-1 text-[11.5px] font-semibold text-[#5b524c]">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
            CMS v2
          </span>
        </div>

        <h1 class="font-display text-[28px] sm:text-[31px] font-bold tracking-[-0.025em] text-[#181411] leading-tight">
          Admin Sign In
        </h1>
        <p class="mt-1.5 text-[14.5px] font-normal text-[#6b625b]">
          Sign in with your administrator credentials to manage content.
        </p>
      </header>

      <!-- Dismissible Status Alert (e.g., Logged out) -->
      <?php if ($success): ?>
      <div
        id="statusAlert"
        role="status"
        aria-live="polite"
        class="mb-5 flex items-center justify-between gap-3 rounded-xl bg-[#e9f9ee] border border-[#bde8ca] px-3.5 py-2.5 text-[13px] font-medium text-[#1b6e37] transition-all duration-200"
      >
        <div class="flex items-center gap-2">
          <svg class="w-4 h-4 shrink-0 text-[#229449]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <span id="statusText"><?= Helper::e($success) ?></span>
        </div>
        <button
          type="button"
          id="dismissAlertBtn"
          aria-label="Dismiss notification"
          class="text-[#1b6e37]/70 hover:text-[#1b6e37] p-0.5 rounded-md transition-colors"
        >
          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
      <?php endif; ?>

      <!-- Error Alert (Server-side + Client-side) -->
      <div
        id="errorAlert"
        role="alert"
        aria-live="polite"
        class="<?= $error ? '' : 'hidden' ?> mb-5 flex items-center gap-2.5 rounded-xl bg-[#fdf0f2] border border-[#f5c2ca] px-3.5 py-2.5 text-[13px] font-medium text-[#8f1d35]"
      >
        <svg class="w-4 h-4 shrink-0 text-[#b02340]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
        </svg>
        <span id="errorText"><?= Helper::e($error ?: '') ?></span>
      </div>

      <!-- Sign In Form -->
      <form id="loginForm" action="<?= Helper::url('/admin/login') ?>" method="POST" novalidate class="space-y-5">
        <?= Csrf::field() ?>

        <!-- Username Field -->
        <div>
          <label for="email" class="block text-[13.5px] font-semibold text-[#2d2723] mb-2">
            Username
          </label>
          <div class="relative">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-[#9a8f87]">
              <svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
              </svg>
            </span>
            <input
              id="email"
              name="email"
              type="text"
              autocomplete="username"
              required
              autofocus
              placeholder="Admin"
              class="modern-input w-full rounded-xl pl-11 pr-4 py-3.5 text-[15px] placeholder:text-[#a89f99]"
            />
          </div>
        </div>

        <!-- Password Field -->
        <div>
          <label for="password" class="block text-[13.5px] font-semibold text-[#2d2723] mb-2">
            Password
          </label>
          <div class="relative">
            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-[#9a8f87]">
              <svg class="w-[18px] h-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
              </svg>
            </span>
            <input
              id="password"
              name="password"
              type="password"
              autocomplete="current-password"
              required
              placeholder="••••••••••••"
              class="modern-input w-full rounded-xl pl-11 pr-11 py-3.5 text-[15px] placeholder:text-[#a89f99]"
            />
            <button
              type="button"
              id="togglePassword"
              aria-label="Toggle password visibility"
              class="absolute inset-y-0 right-0 flex items-center pr-4 text-[#8c817a] hover:text-[#7A1C32] transition-colors"
            >
              <svg id="eyeOpen" class="w-[19px] h-[19px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              <svg id="eyeClosed" class="hidden w-[19px] h-[19px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
              </svg>
            </button>
          </div>
        </div>

        <!-- Submit Button -->
        <div class="pt-2.5">
          <button
            type="submit"
            id="submitBtn"
            class="btn-burgundy group w-full rounded-xl py-3.5 px-5 text-[15px] font-semibold text-white tracking-[0.01em] flex items-center justify-center gap-2 cursor-pointer"
          >
            <span id="btnLabel">Sign In</span>
            <svg id="btnArrow" class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
            </svg>
            <svg id="btnSpinner" class="hidden animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
          </button>
        </div>
      </form>

      <!-- Footer Link -->
      <footer class="mt-8 pt-5 border-t border-[#e8dcd5]/80 flex items-center justify-between text-[13px]">
        <a
          href="<?= Helper::url('/') ?>"
          class="inline-flex items-center gap-1.5 font-medium text-[#5e554f] hover:text-[#7A1C32] transition-colors group"
        >
          <span class="transition-transform duration-200 group-hover:-translate-x-0.5" aria-hidden="true">&larr;</span>
          <span>Back to Website</span>
        </a>
        <span class="text-[11.5px] font-medium text-[#91867f]">
          Developed By <a href="https://cognovait.com/" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#7A1C32] hover:underline">Cognova it</a>
        </span>
      </footer>

    </div>
  </main>

  <script>
    // Dismiss logout alert
    const dismissAlertBtn = document.getElementById('dismissAlertBtn');
    const statusAlert = document.getElementById('statusAlert');
    if (dismissAlertBtn && statusAlert) {
      dismissAlertBtn.addEventListener('click', () => {
        statusAlert.style.opacity = '0';
        statusAlert.style.transform = 'translateY(-4px)';
        setTimeout(() => statusAlert.classList.add('hidden'), 180);
      });
    }

    // Password visibility toggle
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const eyeOpen = document.getElementById('eyeOpen');
    const eyeClosed = document.getElementById('eyeClosed');

    if (togglePassword && passwordInput) {
      togglePassword.addEventListener('click', () => {
        const isPassword = passwordInput.type === 'password';
        passwordInput.type = isPassword ? 'text' : 'password';
        eyeOpen.classList.toggle('hidden', isPassword);
        eyeClosed.classList.toggle('hidden', !isPassword);
        passwordInput.focus();
      });
    }

    // Client-side validation & real form submission
    const loginForm = document.getElementById('loginForm');
    const emailInput = document.getElementById('email');
    const errorAlert = document.getElementById('errorAlert');
    const errorText = document.getElementById('errorText');
    const submitBtn = document.getElementById('submitBtn');
    const btnLabel = document.getElementById('btnLabel');
    const btnArrow = document.getElementById('btnArrow');
    const btnSpinner = document.getElementById('btnSpinner');

    if (loginForm) {
      loginForm.addEventListener('submit', (e) => {
        errorAlert.classList.add('hidden');

        const emailVal = emailInput.value.trim();
        const passVal = passwordInput.value;

        if (!emailVal) {
          e.preventDefault();
          errorText.textContent = 'Please enter your admin username.';
          errorAlert.classList.remove('hidden');
          emailInput.focus();
          return;
        }

        if (!passVal || passVal.length < 4) {
          e.preventDefault();
          errorText.textContent = 'Please enter your account password.';
          errorAlert.classList.remove('hidden');
          passwordInput.focus();
          return;
        }

        submitBtn.disabled = true;
        btnLabel.textContent = 'Signing in...';
        if (btnArrow) btnArrow.classList.add('hidden');
        btnSpinner.classList.remove('hidden');
      });
    }
  </script>
</body>
</html>
