<!--========================== Header section Start ==========================-->
<style>
/* Main Header Container - 1:1 Replica */
.header {
    background: #ffffff !important;
    position: sticky !important; 
    top: 0 !important;
    width: 100% !important;
    z-index: 9999999 !important; /* Extremely high z-index */
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    border-bottom: 1px solid #eaeaec !important; /* Faint gray bottom line */
    box-shadow: none !important; /* No shadow, just clean border */
    transform: none !important; /* Stop JS from moving it */
    animation: none !important; /* Stop JS animations */
    transition: none !important; /* Stop JS delays */
    overflow: visible !important; /* Ensure children can spill out */
}

.header .container-fluid, 
.header .row, 
.header-wrapper, 
.menu-right-wrapper, 
.menu-right-wrapper ul,
.hero-search-bar {
    overflow: visible !important;
}

.header-wrapper {
    padding: 10px 20px !important;
    display: flex !important;
    flex-wrap: wrap !important;
    align-items: center !important;
    max-width: 1400px !important;
    margin: 0 auto !important;
}

/* Hamburger Menu (Left) */
.sidebar-menu-show-hide {
    order: 0 !important;
    background: transparent !important;
    color: #111111 !important;
    font-size: 24px !important;
    margin-right: 15px !important;
    padding: 0 !important;
    border: none !important;
    cursor: pointer !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: auto !important;
    height: auto !important;
}

/* Logo (Left) */
.header-menu-wrapper {
    order: 1 !important;
    padding: 0 !important;
}
.logo-wrapper {
    min-width: 200px !important;
    display: flex !important;
    align-items: center !important;
}
.logo-wrapper img {
    height: 55px !important; /* Increased logo size */
    width: 200px !important; /* Fixed width to prevent FOUC */
    object-fit: contain !important;
    object-position: left center !important;
}

/* Search Bar & Right Section Container */
.menu-right-wrapper {
    order: 3 !important;
    flex-grow: 1 !important;
    display: flex !important;
    justify-content: flex-end !important;
}
.menu-right-wrapper ul {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    width: 100% !important;
    margin: 0 !important;
    padding: 0 !important;
}

/* Search Bar Center (Soft Gray Rounded Pill) */
.hero-search-bar {
    flex-grow: 1 !important;
    max-width: 650px !important;
    margin-left: 40px !important;
    margin-right: auto !important;
    position: relative !important;
    z-index: 999999 !important;
}
.hero-search-bar form {
    position: relative !important;
    display: flex !important;
    align-items: center !important;
    background: #f4f5f8 !important; 
    border-radius: 50px !important; 
    border: 1px solid #e5e7eb !important;
    height: 44px !important;
    padding: 0 18px !important; /* Safe space inside the pill curve */
    gap: 10px !important; /* Proper distance between icon and text */
    transition: all 0.2s ease !important;
    box-sizing: border-box !important;
    overflow: hidden !important;
}
.hero-search-bar form:focus-within {
    border-color: #cbd5e1 !important;
    background: #ffffff !important;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05) !important;
}
.hero-search-bar button.search-btn {
    position: static !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    color: #64748b !important;
    font-size: 15px !important;
    cursor: pointer !important;
    padding: 0 !important;
    margin: 0 !important;
    width: auto !important;
    height: auto !important;
    flex-shrink: 0 !important;
    line-height: 1 !important;
}
.hero-search-bar button.search-btn i {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 15px !important;
    color: #64748b !important;
}
.hero-search-bar button.search-btn span {
    display: none !important; /* Hide extra text */
}
.hero-search-bar input.form--control {
    background: transparent !important;
    border: none !important;
    font-size: 14px !important;
    color: #1e293b !important;
    width: 100% !important;
    flex: 1 !important;
    height: 100% !important;
    outline: none !important;
    box-shadow: none !important;
    padding: 0 !important; /* Natural starting position */
    margin: 0 !important;
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    line-height: 44px !important;
}
.hero-search-bar input.form--control::placeholder {
    color: #7b8593 !important;
}

/* Right Side - Login / Signup (Plain Text) */
.login-registration-list__item {
    margin-left: 25px !important;
    position: relative !important;
}
/* Divider Line */
.login-registration-list__item::before {
    content: '' !important;
    position: absolute !important;
    left: -25px !important;
    top: 50% !important;
    transform: translateY(-50%) !important;
    height: 20px !important;
    width: 1px !important;
    background: #eaeaec !important; /* Faint gray divider */
}
.login-registration-list__item a {
    background: transparent !important; 
    color: #000000 !important;
    font-weight: 600 !important; /* Bold like image */
    font-size: 14px !important; /* Reverted login font size */
    text-decoration: none !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    padding: 5px !important;
    border-radius: 0 !important;
    border: none !important;
}
.login-registration-list__item a i {
    font-size: 18px !important; /* Reverted icon size */
    color: #000000 !important;
}
.login-registration-list__item a:hover {
    color: #f37254 !important; /* Orange hover effect */
}
.login-registration-list__item a:hover i {
    color: #f37254 !important;
}

/* Logout text */
.login-registration-list__item a.login-registration-list__link {
    background: transparent !important;
    color: #000000 !important;
}
.login-registration-list__item a.login-registration-list__link:hover {
    color: #f37254 !important;
}

/* Logged in User Text */
.home a {
    color: #000000 !important;
    font-weight: 600 !important;
    font-size: 14px !important; /* Reverted font size */
    padding-right: 15px !important;
}

/* Nav Links */
.nav-links-container {
    padding: 0 20px !important;
}
.nav-links-container .main-menu {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 25px !important;
    margin: 0 !important;
    padding: 0 !important;
}
.nav-links-container .main-menu li {
    list-style: none !important;
}
.nav-links-container .main-menu li a {
    color: #333333 !important;
    font-weight: 500 !important; /* Reverted weight */
    font-size: 14px !important; /* Reverted menu font size */
    padding: 12px 0 !important;
    display: block !important;
    border-bottom: 2px solid transparent !important;
    border-radius: 0 !important;
    transition: all 0.2s !important;
}
.nav-links-container .main-menu li a:hover,
.nav-links-container .main-menu li a.active {
    color: #f37254 !important;
    border-bottom-color: #f37254 !important;
    background: transparent !important;
}

/* Profile Dropdown (Google Style) */
.profile-dropdown {
    position: relative !important;
    margin-left: 20px !important;
    display: flex !important;
    align-items: center !important;
    height: 32px !important; /* Restrict height to exactly the avatar height */
    width: 32px !important; /* Restrict width */
}
/* Invisible bridge to keep hover active while moving mouse down */
.profile-dropdown::after {
    content: '' !important;
    position: absolute !important;
    bottom: -15px !important;
    left: -20px !important;
    width: 80px !important;
    height: 20px !important;
}
.profile-avatar {
    width: 32px !important;
    height: 32px !important;
    border-radius: 50% !important;
    background: #5c3b99 !important; /* Elegant Purple */
    color: white !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 14px !important;
    font-weight: 600 !important;
    cursor: pointer !important;
    user-select: none !important;
}
.profile-dropdown-menu {
    position: absolute !important;
    top: 100% !important;
    margin-top: 10px !important; /* Replaces the top:120% gap */
    right: 0 !important;
    width: 280px !important;
    background: #fff !important;
    border-radius: 12px !important;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1) !important;
    border: 1px solid #eaeaec !important;
    opacity: 0 !important;
    visibility: hidden !important;
    pointer-events: none !important; /* PREVENT HOVER WHEN CLOSED */
    transform: translateY(10px) !important;
    transition: all 0.3s ease !important;
    z-index: 9999 !important;
    cursor: default !important;
}
.profile-dropdown:hover .profile-dropdown-menu {
    opacity: 1 !important;
    visibility: visible !important;
    pointer-events: auto !important; /* ENABLE HOVER WHEN OPEN */
    transform: translateY(0) !important;
}
.profile-dropdown-header {
    padding: 20px !important;
    text-align: center !important;
    border-bottom: 1px solid #eaeaec !important;
    background: #f8f9fa !important;
    border-radius: 12px 12px 0 0 !important;
}
.profile-dropdown-header .big-avatar {
    width: 60px !important;
    height: 60px !important;
    border-radius: 50% !important;
    background: #5c3b99 !important;
    color: white !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 28px !important;
    font-weight: 600 !important;
    margin: 0 auto 10px !important;
}
.profile-dropdown-header h6 {
    margin: 0 0 5px 0 !important;
    font-size: 16px !important;
    font-weight: 600 !important;
    color: #111 !important;
}
.profile-dropdown-header p {
    margin: 0 !important;
    font-size: 13px !important;
    color: #666 !important;
    word-break: break-all !important;
}
.profile-dropdown-menu ul {
    list-style: none !important;
    padding: 10px 0 !important;
    margin: 0 !important;
    display: block !important;
}
.profile-dropdown-menu ul li {
    padding: 0 !important;
    display: block !important;
    margin: 0 !important;
}
.profile-dropdown-menu ul li a {
    display: flex !important;
    align-items: center !important;
    padding: 10px 20px !important;
    color: #333 !important;
    text-decoration: none !important;
    font-size: 14px !important;
    font-weight: 500 !important;
    transition: background 0.2s !important;
    border: none !important;
}
.profile-dropdown-menu ul li a i {
    width: 24px !important;
    color: #666 !important;
    font-size: 16px !important;
}
.profile-dropdown-menu ul li a:hover {
    background: #f4f5f8 !important;
    color: #111 !important;
}
.profile-dropdown-menu ul li a:hover i {
    color: #f37254 !important;
}
/* Tablet specific adjustments to fit everything on one line (992px - 1250px) */
@media (min-width: 992px) and (max-width: 1250px) {
    .header-wrapper {
        padding: 5px 10px !important;
    }
    .logo-wrapper {
        min-width: 150px !important;
    }
    .logo-wrapper img {
        width: 150px !important;
        height: 45px !important;
    }
    .hero-search-bar {
        margin-left: 10px !important;
        max-width: 250px !important; /* shrink search bar */
    }
    .nav-links-container .main-menu {
        gap: 12px !important; /* smaller gap between links */
    }
    .nav-links-container .main-menu li a {
        font-size: 12px !important; /* smaller font */
    }
    .login-registration-list__item {
        margin-left: 10px !important;
    }
    .login-registration-list__item::before {
        left: -10px !important;
    }
    .login-registration-list__item a {
        font-size: 12px !important;
    }
    .profile-dropdown {
        margin-left: 10px !important;
    }
}

/* Mobile responsive */
@media (min-width: 992px) {
    .sidebar-menu-show-hide {
        display: none !important;
    }
}
@media (max-width: 991px) {
    .header-wrapper {
        padding: 10px 15px !important;
        display: flex !important;
        flex-wrap: wrap !important;
        align-items: center !important;
        width: 100% !important;
        box-sizing: border-box !important;
    }
    .sidebar-menu-show-hide {
        order: 1 !important;
        margin-right: 15px !important;
        font-size: 22px !important;
        flex-shrink: 0 !important;
        display: block !important;
    }
    .header-menu-wrapper {
        order: 2 !important;
        flex-grow: 1 !important;
        display: flex !important;
    }
    .logo-wrapper {
        min-width: auto !important;
        flex-grow: 0 !important;
        flex-shrink: 1 !important;
    }
    .logo-wrapper img {
        width: auto !important;
        max-width: 140px !important;
        height: 35px !important;
        object-fit: contain !important;
    }
    .mobile-header-auth {
        order: 3 !important;
        flex-shrink: 0 !important;
        display: flex !important;
        align-items: center !important;
    }
    .mobile-header-auth a {
        padding: 0 !important;
        display: flex !important;
        align-items: center !important;
    }
    .mobile-header-auth a i {
        font-size: 26px !important;
        color: #111 !important;
    }
    .mobile-header-auth .profile-avatar {
        width: 32px !important;
        height: 32px !important;
        border-radius: 50% !important;
        background: #5c3b99 !important;
        color: white !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 14px !important;
        font-weight: 600 !important;
    }
    .menu-right-wrapper {
        order: 4 !important;
        width: 100% !important;
        margin-top: 10px !important;
        flex-grow: 1 !important;
    }
    .menu-right-wrapper ul {
        display: flex !important;
        align-items: center !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    .menu-right-wrapper .profile-dropdown,
    .menu-right-wrapper .login-registration-list__item,
    .menu-right-wrapper .nav-links-container,
    .menu-right-wrapper .language {
        display: none !important;
    }
    .hero-search-bar { 
        display: block !important; 
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        list-style: none !important;
        position: relative !important;
    }
    .hero-search-bar form {
        display: flex !important;
        align-items: center !important;
        height: 40px !important;
        border: 1px solid #d1d5db !important;
        width: 100% !important;
        border-radius: 20px !important;
        background: #f4f5f8 !important;
        padding: 0 14px !important;
        gap: 10px !important;
    }
    .hero-search-bar form input {
        font-size: 14px !important;
        padding: 0 !important;
        width: 100% !important;
        background: transparent !important;
        border: none !important;
        outline: none !important;
        flex-grow: 1 !important;
    }
    .hero-search-bar button.search-btn {
        position: static !important;
        width: auto !important;
        background: transparent !important;
        border: none !important;
        color: #64748b !important;
        padding: 0 !important;
        display: flex !important;
        align-items: center !important;
    }
    .hero-search-bar button.search-btn span {
        display: none !important;
    }
}

@media (min-width: 992px) {
    .mobile-header-auth { display: none !important; }
}

/* CashKaro-Style 2-Column Search Recommendation Box */
.search-recommendation-box {
    display: none;
    position: absolute !important;
    top: calc(100% + 8px) !important;
    left: 0 !important;
    width: 680px !important;
    max-width: 92vw !important;
    background: #ffffff !important;
    border: 1px solid #d9e2ec !important;
    border-radius: 16px !important;
    box-shadow: 0 15px 40px rgba(15, 23, 42, 0.16), 0 2px 8px rgba(15, 23, 42, 0.06) !important;
    z-index: 9999999 !important;
    padding: 0 !important;
    overflow: hidden !important;
    text-align: left !important;
}

/* Open on focus, click, or active class */
.hero-search-bar:focus-within .search-recommendation-box,
.search-recommendation-box.active {
    display: block !important;
}

.ck-dropdown-grid {
    display: flex !important;
    min-height: 380px !important;
}

/* Left Column - Clean White Background (CashKaro 1:1) */
.ck-left-col {
    width: 48% !important;
    background: #ffffff !important;
    border-right: 1px solid #f1f5f9 !important;
    display: flex !important;
    flex-direction: column !important;
}

.ck-col-header {
    padding: 12px 18px !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    color: #1e293b !important;
    background: #f8fafc !important;
    border-bottom: 1px solid #f1f5f9 !important;
    letter-spacing: -0.1px !important;
}

.ck-trending-list {
    display: flex !important;
    flex-direction: column !important;
    overflow-y: auto !important;
    max-height: 320px !important;
}

.ck-list-item {
    padding: 11px 18px !important;
    border-bottom: 1px solid #f8fafc !important;
    display: block !important;
    text-decoration: none !important;
    background: #ffffff !important;
    transition: background 0.15s ease !important;
}
.ck-list-item:last-child {
    border-bottom: none !important;
}
.ck-list-item:hover {
    background: #f8fafc !important;
}
.ck-item-title {
    font-size: 13.5px !important;
    font-weight: 500 !important;
    color: #1e293b !important;
    display: block !important;
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    line-height: 1.35 !important;
}
.ck-item-tag {
    font-size: 12px !important;
    font-weight: 500 !important;
    color: #2563eb !important;
    display: block !important;
    margin-top: 2px !important;
}

/* See More Link at bottom of left column (CashKaro 1:1) */
.ck-see-more-link {
    display: none;
    padding: 12px 18px !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    color: #2563eb !important;
    text-decoration: none !important;
    align-items: center !important;
    gap: 8px !important;
    margin-top: auto !important;
    border-top: 1px solid #f1f5f9 !important;
    transition: color 0.15s ease !important;
}
.ck-see-more-link.show {
    display: flex !important;
}
.ck-see-more-link:hover {
    color: #1d4ed8 !important;
}

/* Right Column */
.ck-right-col {
    width: 52% !important;
    background: #ffffff !important;
    padding: 14px !important;
    display: flex !important;
    flex-direction: column !important;
    justify-content: space-between !important;
    gap: 12px !important;
}

/* Big Hero Card */
.ck-hero-card {
    background: #f8fafc !important;
    border: 1px solid #f1f5f9 !important;
    border-radius: 12px !important;
    padding: 24px 16px !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    justify-content: center !important;
    text-decoration: none !important;
    gap: 12px !important;
    transition: all 0.2s ease !important;
    flex-grow: 1 !important;
}
.ck-hero-card:hover {
    background: #f1f5f9 !important;
}
.ck-hero-logo {
    height: 64px !important;
    width: 160px !important;
    max-width: 90% !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
}
.ck-hero-logo img {
    max-height: 100% !important;
    max-width: 100% !important;
    object-fit: contain !important;
}
.ck-hero-action-text {
    font-size: 14px !important;
    font-weight: 600 !important;
    color: #2563eb !important;
    letter-spacing: -0.1px !important;
    text-align: center !important;
    margin-top: 4px !important;
}

/* Bottom Picks Grid */
.ck-picks-grid {
    display: grid !important;
    grid-template-columns: 1fr 1fr !important;
    gap: 10px !important;
}
.ck-pick-card {
    background: #ffffff !important;
    border: 1px solid #f1f5f9 !important;
    border-radius: 10px !important;
    padding: 12px 10px !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    text-decoration: none !important;
    justify-content: space-between !important;
    min-height: 125px !important;
    transition: all 0.2s ease !important;
}
.ck-pick-card:hover {
    background: #f8fafc !important;
}
.ck-pick-header {
    font-size: 11.5px !important;
    font-weight: 600 !important;
    color: #334155 !important;
    text-align: center !important;
    margin-bottom: 6px !important;
}
.ck-pick-logo {
    height: 28px !important;
    max-width: 85px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    margin-bottom: 6px !important;
}
.ck-pick-logo img {
    max-height: 100% !important;
    max-width: 100% !important;
    object-fit: contain !important;
}
.ck-pick-brand {
    font-size: 18px !important;
    font-weight: 800 !important;
    color: #0f172a !important;
    letter-spacing: -0.5px !important;
    margin: 6px 0 8px 0 !important;
    line-height: 1 !important;
}
.ck-pick-brand.ck-amazon {
    font-family: inherit !important;
    color: #111111 !important;
}
.ck-pick-brand.ck-amazon span {
    color: #ea580c !important;
    font-size: 14px !important;
}
.ck-pick-desc {
    font-size: 10.5px !important;
    font-weight: 500 !important;
    color: #475569 !important;
    line-height: 1.3 !important;
    text-align: center !important;
    display: -webkit-box !important;
    -webkit-line-clamp: 2 !important;
    -webkit-box-orient: vertical !important;
    overflow: hidden !important;
}

/* Live Search Results (typing state) */
.search-rec-results {
    padding: 16px !important;
}
.search-rec-section {
    margin-bottom: 16px !important;
}
.search-rec-section:last-child {
    margin-bottom: 0 !important;
}
.search-rec-title {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    font-size: 11px !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.6px !important;
    color: #64748b !important;
    margin-bottom: 10px !important;
}
.search-rec-title span i {
    margin-right: 6px !important;
}
.search-rec-items-list {
    display: flex !important;
    flex-direction: column !important;
    gap: 4px !important;
}
.search-rec-item {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding: 8px 10px !important;
    border-radius: 8px !important;
    text-decoration: none !important;
    transition: background 0.15s ease !important;
}
.search-rec-item:hover {
    background: #f1f5f9 !important;
}
.search-rec-item-left {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    flex-grow: 1 !important;
    min-width: 0 !important;
}
.search-rec-item-icon {
    width: 30px !important;
    height: 30px !important;
    border-radius: 6px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    background: #e2e8f0 !important;
    color: #475569 !important;
    font-size: 13px !important;
    flex-shrink: 0 !important;
    overflow: hidden !important;
}
.search-rec-item-icon img {
    max-width: 100% !important;
    max-height: 100% !important;
    object-fit: contain !important;
}
.search-rec-item-info {
    min-width: 0 !important;
    flex-grow: 1 !important;
}
.search-rec-item-title {
    font-size: 13px !important;
    font-weight: 600 !important;
    color: #1e293b !important;
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
}
.search-rec-item-sub {
    font-size: 11px !important;
    color: #64748b !important;
}
.search-rec-badge {
    font-size: 10px !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    padding: 3px 8px !important;
    border-radius: 4px !important;
    letter-spacing: 0.5px !important;
    flex-shrink: 0 !important;
}
.search-rec-badge.badge-code {
    background: #dbeafe !important;
    color: #1d4ed8 !important;
}
.search-rec-badge.badge-deal {
    background: #dcfce7 !important;
    color: #15803d !important;
}
.search-rec-badge.badge-store {
    background: #fef3c7 !important;
    color: #b45309 !important;
}
.search-rec-footer-btn {
    display: none !important;
    align-items: center !important;
    justify-content: space-between !important;
    margin-top: 10px !important;
    padding: 10px 14px !important;
    background: #f8fafc !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 8px !important;
    color: #334155 !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    text-decoration: none !important;
    transition: all 0.15s ease !important;
}
.search-rec-footer-btn.show {
    display: flex !important;
}
.search-rec-footer-btn:hover {
    background: #4f46e5 !important;
    border-color: #4f46e5 !important;
    color: #ffffff !important;
}
.search-rec-loading, .search-rec-empty {
    text-align: center !important;
    padding: 20px 16px !important;
    color: #64748b !important;
    font-size: 13px !important;
}

/* Mobile Responsiveness */
@media (max-width: 768px) {
    .search-recommendation-box {
        width: 100% !important;
        max-width: 100% !important;
        left: 0 !important;
        max-height: 80vh !important;
        overflow-y: auto !important;
    }
    .ck-dropdown-grid {
        flex-direction: column !important;
    }
    .ck-left-col, .ck-right-col {
        width: 100% !important;
        border-right: none !important;
    }
    /* ==============================================================
       CASHKARO 1:1 MOBILE DRAWER (TOP-TO-BOTTOM CATEGORIES DRAWER)
       ============================================================== */
    body.drawer-open {
        overflow: hidden !important;
    }

    .sidebar-overlay {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        height: 100dvh !important;
        background: rgba(0, 0, 0, 0.6) !important;
        backdrop-filter: blur(2px) !important;
        -webkit-backdrop-filter: blur(2px) !important;
        z-index: 99999998 !important;
        visibility: hidden !important;
        opacity: 0 !important;
        transition: opacity 0.25s ease, visibility 0.25s ease !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    .sidebar-overlay.show {
        visibility: visible !important;
        opacity: 1 !important;
    }

    .sidebar-menu-wrapper {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        bottom: 0 !important;
        width: 300px !important;
        max-width: 82vw !important;
        height: 100vh !important;
        height: 100dvh !important;
        background: #ffffff !important;
        transform: translateX(-105%) !important;
        transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1) !important;
        box-shadow: 6px 0 25px rgba(0, 0, 0, 0.2) !important;
        display: flex !important;
        flex-direction: column !important;
        overflow: hidden !important;
        z-index: 99999999 !important;
        padding: 0 !important;
        margin: 0 !important;
        font-family: 'Plus Jakarta Sans', sans-serif !important;
    }
    .sidebar-menu-wrapper.show {
        transform: translateX(0) !important;
    }

    /* CashKaro Drawer Top Header */
    .ck-drawer-header {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        padding: 16px 20px !important;
        background: #ffffff !important;
        border-bottom: 1px solid #f1f5f9 !important;
        flex-shrink: 0 !important;
        height: 58px !important;
    }
    .ck-drawer-title {
        font-size: 17px !important;
        font-weight: 700 !important;
        color: #111827 !important;
        letter-spacing: -0.2px !important;
    }
    .ck-drawer-close {
        background: transparent !important;
        border: none !important;
        color: #374151 !important;
        font-size: 19px !important;
        cursor: pointer !important;
        padding: 4px !important;
        line-height: 1 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }
    .ck-drawer-close:hover {
        color: #e11d48 !important;
    }

    /* CashKaro Drawer Scrollable Body */
    .ck-drawer-body {
        flex: 1 !important;
        overflow-y: auto !important;
        -webkit-overflow-scrolling: touch !important;
        padding: 6px 0 30px 0 !important;
    }
    .ck-drawer-nav {
        list-style: none !important;
        padding: 0 !important;
        margin: 0 !important;
    }
    .ck-drawer-nav li {
        margin: 0 !important;
        padding: 0 !important;
    }
    .ck-nav-item {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        padding: 12px 20px !important;
        font-size: 14.5px !important;
        font-weight: 600 !important;
        color: #1f2937 !important;
        text-decoration: none !important;
        transition: background 0.15s ease, color 0.15s ease !important;
        border: none !important;
    }
    .ck-nav-item:hover, .ck-nav-item:active {
        background: #f8fafc !important;
        color: #e11d48 !important;
    }
    .ck-nav-item.active {
        color: #e11d48 !important;
    }
    .ck-nav-left {
        display: flex !important;
        align-items: center !important;
        gap: 14px !important;
    }
    .ck-nav-left i {
        font-size: 16px !important;
        color: #1f2937 !important;
        width: 22px !important;
        text-align: center !important;
    }
    .ck-nav-item.active .ck-nav-left i {
        color: #e11d48 !important;
    }
    .ck-nav-arrow {
        font-size: 12px !important;
        color: #9ca3af !important;
    }
    .ck-drawer-divider {
        height: 1px !important;
        background: #f1f5f9 !important;
        margin: 8px 18px !important;
    }
    .ck-drawer-section-label {
        font-size: 11px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
        color: #9ca3af !important;
        padding: 8px 20px 4px 20px !important;
    }
    .ck-drawer-user-card {
        display: flex !important;
        align-items: center !important;
        gap: 12px !important;
        padding: 12px 20px !important;
        background: #f8fafc !important;
    }
    .ck-drawer-user-avatar {
        width: 42px !important;
        height: 42px !important;
        border-radius: 50% !important;
        background: #e11d48 !important;
        color: #ffffff !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-weight: 700 !important;
        font-size: 16px !important;
        overflow: hidden !important;
        flex-shrink: 0 !important;
    }
    .ck-drawer-user-avatar img {
        width: 100% !important;
        height: 100% !important;
        object-fit: cover !important;
    }
    .ck-drawer-user-meta h6 {
        margin: 0 !important;
        font-size: 14px !important;
        font-weight: 700 !important;
        color: #111827 !important;
    }
    .ck-drawer-user-meta a {
        font-size: 12px !important;
        color: #e11d48 !important;
        text-decoration: none !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 4px !important;
        margin-top: 2px !important;
    }
</style>
@php
$pages = App\Models\Page::where('tempname', $activeTemplate)->get();
$user = auth()->user();

$headerCache = \Illuminate\Support\Facades\Cache::remember('header_search_dropdown_data_v1', 1800, function () {
    $allStores = App\Models\Store::where('status', 1)
        ->with(['coupons' => function($q) {
            $q->where('status', 1)->select('id', 'store_id', 'title');
        }])
        ->get();

    // Trending Stores for Left List (Flipkart, Nilkamal, Bacca / top stores)
    $trendingStores = $allStores->sortBy(function($s) {
        if (stripos($s->name, 'Flipkart') !== false) return 1;
        if (stripos($s->name, 'Nilkamal') !== false) return 2;
        if (stripos($s->name, 'Bacca') !== false) return 3;
        return 4;
    })->take(3)->values();

    // Trending Products / Coupons for Left List
    $trendingCoupons = App\Models\Coupon::with('store')
        ->where('status', 1)
        ->latest()
        ->take(4)
        ->get();

    // All Stores & Coupons for instant 0ms client-side search matching (zero N+1)
    $allStoresSearchData = $allStores->map(function($s) {
        $c = $s->coupons->first();
        return [
            'id' => $s->id,
            'name' => $s->name,
            'title' => $s->name,
            'image' => getImage(getFilePath('store') . '/' . $s->image),
            'url' => route('store.coupons', $s->id, false),
            'tag' => 'in Stores',
            'subtitle' => $c ? $c->title : 'Visit Store & Earn Cashback'
        ];
    })->values();

    $allCouponsSearchData = App\Models\Coupon::with('store')->where('status', 1)->latest()->take(40)->get()->map(function($c) {
        return [
            'id' => $c->id,
            'name' => @$c->store->name ?: $c->title,
            'title' => $c->title,
            'image' => @$c->store->image ? getImage(getFilePath('store') . '/' . $c->store->image) : '',
            'url' => route('coupon.details', $c->slug ?? $c->id, false),
            'tag' => 'in Products',
            'subtitle' => $c->title
        ];
    })->values();

    // Hero Store, Pick of the Day & Pick of the Week (derived in-memory without extra SQL queries)
    $heroStore = $allStores->first(function($s) {
        return stripos($s->name, 'Flipkart') !== false;
    }) ?? $allStores->first();
    $heroCoupon = $heroStore ? $heroStore->coupons->first() : null;

    $pickOfDayStore = $allStores->first(function($s) use ($heroStore) {
        return !$heroStore || $s->id !== $heroStore->id;
    });
    $pickOfDayCoupon = $pickOfDayStore ? $pickOfDayStore->coupons->first() : null;

    $excludeIds = array_filter([@$heroStore->id, @$pickOfDayStore->id]);
    $pickOfWeekStore = $allStores->first(function($s) use ($excludeIds) {
        return !in_array($s->id, $excludeIds, true);
    });
    $pickOfWeekCoupon = $pickOfWeekStore ? $pickOfWeekStore->coupons->first() : null;

    return compact(
        'trendingStores',
        'trendingCoupons',
        'allStoresSearchData',
        'allCouponsSearchData',
        'heroStore',
        'heroCoupon',
        'pickOfDayStore',
        'pickOfDayCoupon',
        'pickOfWeekStore',
        'pickOfWeekCoupon'
    );
});

$trendingStores = $headerCache['trendingStores'];
$trendingCoupons = $headerCache['trendingCoupons'];
$allStoresSearchData = $headerCache['allStoresSearchData'];
$allCouponsSearchData = $headerCache['allCouponsSearchData'];
$heroStore = $headerCache['heroStore'];
$heroCoupon = $headerCache['heroCoupon'];
$pickOfDayStore = $headerCache['pickOfDayStore'];
$pickOfDayCoupon = $headerCache['pickOfDayCoupon'];
$pickOfWeekStore = $headerCache['pickOfWeekStore'];
$pickOfWeekCoupon = $headerCache['pickOfWeekCoupon'];
@endphp
<div class="header" id="header">
    <div class="container-fluid container-custom position-relative">
        <div class="row">
            <div class="header-wrapper">
                <!-- ham menu -->
                <i class="fas fa-bars sidebar-menu-show-hide"></i>
                <div class="header-menu-wrapper align-items-center d-flex">
                    <div class="logo-wrapper">
                        <a href="{{ route('home') }}" class="logo-normal">
                            <img src="{{ getImage(getFilePath('logoIcon') . '/logo.png') }}" alt="{{ config('app.name') }}" height="60" fetchpriority="high">
                        </a>
                    </div>
                </div>
                <!-- / logo -->
                {{-- Mobile only: profile/login directly in header row 1 --}}
                @auth
                @php $user = auth()->user(); $name = $user->firstname ?? $user->username; $initial = strtoupper(substr($name, 0, 1)); @endphp
                <div class="mobile-header-auth">
                    <div class="profile-avatar">{{ $initial }}</div>
                </div>
                @else
                <div class="mobile-header-auth">
                    <a href="{{ route('user.login') }}"><i class="fa fa-user"></i></a>
                </div>
                @endauth
                <div class="menu-right-wrapper">
                    <ul>
                        <li class="hero-search-bar" id="heroSearchBarContainer">
                            <form action="{{route('single.coupon.search')}}" method="get" id="headerSearchForm" autocomplete="off">
                                <button class="search-btn" type="submit" aria-label="Search"><i class="fas fa-search"></i></button>
                                <input class="form--control" id="headerSearchInput" name="search" type="text" 
                                       placeholder="@lang('Search for any brand or product')" autocomplete="off" 
                                       value="{{ request()->search ?? '' }}"
                                       oninput="window.ckHandleHeaderSearch && window.ckHandleHeaderSearch(this.value)"
                                       onfocus="window.ckShowHeaderDropdown && window.ckShowHeaderDropdown(this.value)"
                                       onclick="window.ckShowHeaderDropdown && window.ckShowHeaderDropdown(this.value)">
                            </form>

                            <!-- SMART RECOMMENDATIONS DROPDOWN (CashKaro Exact 2-Column Replica) -->
                            <div class="search-recommendation-box" id="searchRecommendationBox">
                                <!-- Loading Spinner -->
                                <div class="search-rec-loading" id="searchRecLoading" style="display: none;">
                                    <i class="fas fa-spinner fa-spin"></i> @lang('Searching offers & stores...')
                                </div>

                                <div class="ck-dropdown-grid" id="ckDropdownGrid">
                                    <!-- LEFT COLUMN: Trending Deals or Live Search Results -->
                                    <div class="ck-left-col">
                                        <div class="ck-col-header" id="ckColHeader">
                                            Trending Deals:
                                        </div>
                                        <div class="ck-trending-list" id="ckItemsList">
                                            @foreach($trendingStores as $tStore)
                                            @php
                                                $tCoupon = $tStore->coupons->first();
                                                $tSubtitle = $tCoupon ? $tCoupon->title : 'Visit Store & Earn Cashback';
                                                $tImg = getImage(getFilePath('store').'/'.$tStore->image);
                                            @endphp
                                            <a href="{{ route('store.coupons', $tStore->id) }}" 
                                               class="ck-list-item"
                                               data-name="{{ $tStore->name }}"
                                               data-image="{{ $tImg }}"
                                               data-subtitle="{{ $tSubtitle }}"
                                               data-url="{{ route('store.coupons', $tStore->id) }}"
                                               data-tag="in Stores">
                                                <span class="ck-item-title">{{ $tStore->name }}</span>
                                                <span class="ck-item-tag">in Stores</span>
                                            </a>
                                            @endforeach

                                            @foreach($trendingCoupons as $tCoupon)
                                            @php
                                                $cStore = $tCoupon->store;
                                                $cImg = $cStore ? getImage(getFilePath('store').'/'.$cStore->image) : '';
                                                $cSubtitle = $tCoupon->title;
                                                $cName = $cStore ? $cStore->name : $tCoupon->title;
                                            @endphp
                                            <a href="{{ route('coupon.details', $tCoupon->slug ?? $tCoupon->id) }}" 
                                               class="ck-list-item"
                                               data-name="{{ $cName }}"
                                               data-image="{{ $cImg }}"
                                               data-subtitle="{{ $cSubtitle }}"
                                               data-url="{{ route('coupon.details', $tCoupon->slug ?? $tCoupon->id) }}"
                                               data-tag="in Products">
                                                <span class="ck-item-title">{{ Str::limit($tCoupon->title, 42) }}</span>
                                                <span class="ck-item-tag">in Products</span>
                                            </a>
                                            @endforeach
                                        </div>

                                        <!-- See More Link at bottom of left column (CashKaro 1:1) -->
                                        <a href="#" id="ckSeeMoreBtn" class="ck-see-more-link" style="display: none;">
                                            <span>@lang('See More')</span>
                                            <i class="fas fa-arrow-right"></i>
                                        </a>

                                        <!-- Empty State when search returns 0 results -->
                                        <div class="ck-search-empty" id="ckSearchEmpty" style="display: none; padding: 30px 15px; text-align: center;">
                                            <i class="fas fa-search-minus fa-2x text-muted mb-2"></i>
                                            <p style="font-size: 13px; color: #64748b; margin-bottom: 4px;">@lang('No stores or coupons match your search.')</p>
                                            <small class="text-muted" style="font-size: 11px;">@lang('Press Enter to see all related results')</small>
                                        </div>
                                    </div>

                                    <!-- RIGHT COLUMN: Dynamic Hero Preview Card + Picks -->
                                    <div class="ck-right-col">
                                        <!-- Big Hero Store Card (Dynamic Preview on Search) -->
                                        @php
                                            $initialHeroImg = $heroStore ? getImage(getFilePath('store').'/'.$heroStore->image) : '';
                                            $initialHeroName = $heroStore ? $heroStore->name : 'Trending Deal';
                                            $initialHeroSub = @$heroCoupon ? Str::limit($heroCoupon->title, 32) : 'Up To 3% Cashback';
                                            $initialHeroUrl = $heroStore ? route('store.coupons', $heroStore->id) : '#';
                                        @endphp
                                        <a href="{{ $initialHeroUrl }}" class="ck-hero-card" id="ckHeroCard">
                                            <div class="ck-hero-logo" id="ckHeroLogoBox">
                                                <img id="ckHeroImg" src="{{ $initialHeroImg }}" alt="{{ $initialHeroName }}">
                                            </div>
                                            <div class="ck-hero-action-text" id="ckHeroSubtitle">
                                                {{ $initialHeroSub }}
                                            </div>
                                        </a>

                                        <!-- Bottom 2 Pick Cards -->
                                        <div class="ck-picks-grid" id="ckPicksGrid">
                                            <!-- Pick of the Day -->
                                            @if($pickOfDayStore)
                                            <a href="{{ route('store.coupons', $pickOfDayStore->id) }}" class="ck-pick-card">
                                                <div class="ck-pick-header">Pick of the Day</div>
                                                <div class="ck-pick-logo">
                                                    <img src="{{ getImage(getFilePath('store').'/'.$pickOfDayStore->image) }}" alt="{{ $pickOfDayStore->name }}">
                                                </div>
                                                <div class="ck-pick-desc">{{ @$pickOfDayCoupon->title ? Str::limit($pickOfDayCoupon->title, 38) : $pickOfDayStore->name }}</div>
                                            </a>
                                            @endif

                                            <!-- Pick of the Week -->
                                            @if($pickOfWeekStore)
                                            <a href="{{ route('store.coupons', $pickOfWeekStore->id) }}" class="ck-pick-card">
                                                <div class="ck-pick-header">Pick of the Week</div>
                                                <div class="ck-pick-logo">
                                                    <img src="{{ getImage(getFilePath('store').'/'.$pickOfWeekStore->image) }}" alt="{{ $pickOfWeekStore->name }}">
                                                </div>
                                                <div class="ck-pick-desc">{{ @$pickOfWeekCoupon->title ? Str::limit($pickOfWeekCoupon->title, 38) : $pickOfWeekStore->name }}</div>
                                            </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        
                        <!-- Moved Nav Links Here -->
                        <li class="nav-links-container">
                            <ul class="main-menu">
                                @if(auth()->check() && auth()->user()->signup_type == 2)
                                    <li><a href="{{ route('affiliate') }}">@lang('Affiliates')</a></li>
                                    <li><a href="{{ route('blog') }}">@lang('Blogs')</a></li>
                                    <li><a href="{{ route('user.my.earnings') }}">@lang('Earning')</a></li>
                                @else
                                    <li class="home">
                                        <a class="{{ Request::routeIs('home') ? 'active' : 'demo-class' }}"
                                            href="{{ route('home') }}">@lang('Home')</a>
                                    </li>
                                    @foreach ($pages as $page)
                                        @if ($page->slug != '/')
                                        <li>
                                            <a class="{{ request()->url() === route('pages', [$page->slug]) ? 'active' : '' }}"
                                                href="{{ route('pages', [$page->slug]) }}">{{ __($page->name) }}
                                            </a>
                                        </li>
                                        @endif
                                    @endforeach
                                    <li><a href="{{ route('user.my.earnings') }}">@lang('Earning')</a></li>
                                @endif
                            </ul>
                        </li>
                        
                        @auth
                        @php
                            $user = auth()->user();
                            $name = $user->firstname ?? $user->username;
                            $initial = strtoupper(substr($name, 0, 1));
                        @endphp
                        <li class="profile-dropdown">
                            <div class="profile-avatar">{{ $initial }}</div>
                            <div class="profile-dropdown-menu">
                                <div class="profile-dropdown-header">
                                    <div class="big-avatar">{{ $initial }}</div>
                                    <h6>{{ $name }}</h6>
                                    <p>{{ $user->email }}</p>
                                    <a href="{{ route('user.home') }}" class="btn btn--base mt-3" style="width: 100%; border-radius: 20px;">@lang('Dashboard')</a>
                                </div>
                                <ul>
                                    <li style="border-top: 1px solid #eaeaec; margin-top: 5px; padding-top: 5px;">
                                        <a href="{{ route('user.logout') }}"><i class="fas fa-sign-out-alt"></i> @lang('Sign out')</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        @else
                        <li class="login-registration-list__item">
                            <a href="{{ route('user.login') }}" class="">
                                <i class="fa fa-user"></i>
                                 <span class="login-text">@lang('Login/Signup')</span>
                            </a>
                        </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CashKaro Style Category Drawer -->
<div class="sidebar-menu-wrapper">
    <!-- Top Bar with Category title and Close (✕) button -->
    <div class="ck-drawer-header">
        <span class="ck-drawer-title">@lang('Category')</span>
        <button type="button" class="ck-drawer-close close-hide-show" aria-label="Close">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <!-- Scrollable Drawer Body -->
    <div class="ck-drawer-body">
        @auth
        @php
            $user = auth()->user();
            $name = $user ? ($user->fullname ?? $user->firstname ?? $user->username) : 'User';
            $initial = strtoupper(substr($name, 0, 1));
        @endphp
        <div class="ck-drawer-user-card">
            <div class="ck-drawer-user-avatar">
                @if(!empty($user->image) && file_exists(getFilePath('userProfile') . '/' . $user->image))
                    <img src="{{ getImage(getFilePath('userProfile') . '/' . $user->image, getFileSize('userProfile')) }}" alt="{{ $name }}">
                @else
                    <span>{{ $initial }}</span>
                @endif
            </div>
            <div class="ck-drawer-user-meta">
                <h6>{{ $name }}</h6>
                <a href="{{ route('user.home') }}"><i class="fas fa-th-large"></i> @lang('My Dashboard')</a>
            </div>
        </div>
        <div class="ck-drawer-divider"></div>
        @endauth

        <!-- Main Navigation Links -->
        <ul class="ck-drawer-nav">
            <li>
                <a href="{{ route('home') }}" class="ck-nav-item {{ Request::routeIs('home') ? 'active' : '' }}">
                    <span class="ck-nav-left"><i class="fas fa-home"></i> @lang('Home')</span>
                    <i class="fas fa-chevron-right ck-nav-arrow"></i>
                </a>
            </li>

            @foreach ($pages as $page)
                @if ($page->slug != '/')
                    @php
                        $pName = strtolower($page->name);
                        $pIcon = 'fas fa-tag';
                        if (str_contains($pName, 'coupon')) $pIcon = 'fas fa-ticket-alt';
                        elseif (str_contains($pName, 'cashback')) $pIcon = 'fas fa-coins';
                        elseif (str_contains($pName, 'deal')) $pIcon = 'fas fa-fire';
                        elseif (str_contains($pName, 'affiliate')) $pIcon = 'fas fa-users';
                        elseif (str_contains($pName, 'blog')) $pIcon = 'fas fa-newspaper';
                    @endphp
                    <li>
                        <a href="{{ route('pages', [$page->slug]) }}" class="ck-nav-item {{ request()->url() === route('pages', [$page->slug]) ? 'active' : '' }}">
                            <span class="ck-nav-left"><i class="{{ $pIcon }}"></i> {{ __($page->name) }}</span>
                            <i class="fas fa-chevron-right ck-nav-arrow"></i>
                        </a>
                    </li>
                @endif
            @endforeach

            @if(Route::has('feature.store'))
            <li>
                <a href="{{ route('feature.store') }}" class="ck-nav-item {{ Request::routeIs('feature.store') ? 'active' : '' }}">
                    <span class="ck-nav-left"><i class="fas fa-store"></i> @lang('All Stores')</span>
                    <i class="fas fa-chevron-right ck-nav-arrow"></i>
                </a>
            </li>
            @endif
        </ul>

        <!-- Top Categories from Database (CashKaro replica) -->
        @php
            $drawerCats = \Illuminate\Support\Facades\Cache::remember('header_drawer_cats_8', 1800, function () {
                return App\Models\Category::where('status', 1)->take(8)->get();
            });
        @endphp
        @if($drawerCats && $drawerCats->count() > 0)
            <div class="ck-drawer-divider"></div>
            <div class="ck-drawer-section-label">@lang('Top Categories')</div>
            <ul class="ck-drawer-nav">
                @foreach($drawerCats as $cat)
                    @php
                        $cName = strtolower($cat->name);
                        $cIcon = 'fas fa-shapes';
                        if (str_contains($cName, 'mobile') || str_contains($cName, 'phone')) $cIcon = 'fas fa-mobile-alt';
                        elseif (str_contains($cName, 'laptop') || str_contains($cName, 'computer')) $cIcon = 'fas fa-laptop';
                        elseif (str_contains($cName, 'fashion') || str_contains($cName, 'cloth')) $cIcon = 'fas fa-tshirt';
                        elseif (str_contains($cName, 'shoe') || str_contains($cName, 'footwear')) $cIcon = 'fas fa-shoe-prints';
                        elseif (str_contains($cName, 'beauty') || str_contains($cName, 'cosmetic')) $cIcon = 'fas fa-gem';
                        elseif (str_contains($cName, 'grocery') || str_contains($cName, 'food')) $cIcon = 'fas fa-shopping-basket';
                        elseif (str_contains($cName, 'electronic')) $cIcon = 'fas fa-tv';
                        elseif (str_contains($cName, 'health')) $cIcon = 'fas fa-heartbeat';
                        elseif (str_contains($cName, 'travel')) $cIcon = 'fas fa-plane';
                    @endphp
                    <li>
                        <a href="{{ route('category.coupons', $cat->id) }}" class="ck-nav-item">
                            <span class="ck-nav-left">
                                <i class="{{ $cIcon }}"></i>
                                {{ $cat->name }}
                            </span>
                            <i class="fas fa-chevron-right ck-nav-arrow"></i>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif

        <div class="ck-drawer-divider"></div>

        <!-- Account Section -->
        <ul class="ck-drawer-nav">
            @auth
                <li>
                    <a href="{{ route('user.home') }}" class="ck-nav-item {{ Request::routeIs('user.home') ? 'active' : '' }}">
                        <span class="ck-nav-left"><i class="fas fa-tachometer-alt"></i> @lang('Dashboard')</span>
                        <i class="fas fa-chevron-right ck-nav-arrow"></i>
                    </a>
                </li>
                @if(Route::has('user.my.earnings'))
                <li>
                    <a href="{{ route('user.my.earnings') }}" class="ck-nav-item {{ Request::routeIs('user.my.earnings') ? 'active' : '' }}">
                        <span class="ck-nav-left"><i class="fas fa-wallet"></i> @lang('My Earnings')</span>
                        <i class="fas fa-chevron-right ck-nav-arrow"></i>
                    </a>
                </li>
                @endif
                <li>
                    <a href="{{ route('user.logout') }}" class="ck-nav-item" style="color: #ef4444 !important;">
                        <span class="ck-nav-left"><i class="fas fa-sign-out-alt" style="color: #ef4444 !important;"></i> @lang('Logout')</span>
                        <i class="fas fa-chevron-right ck-nav-arrow"></i>
                    </a>
                </li>
            @else
                <li>
                    <a href="{{ route('user.login') }}" class="ck-nav-item">
                        <span class="ck-nav-left"><i class="fas fa-user-circle"></i> @lang('Login / Signup')</span>
                        <i class="fas fa-chevron-right ck-nav-arrow"></i>
                    </a>
                </li>
            @endauth
        </ul>
    </div>
</div>

<script>
(function() {
    // Expose global variables and helper functions immediately
    window.ckLocalStores = @json($allStoresSearchData ?? []);
    window.ckLocalCoupons = @json($allCouponsSearchData ?? []);
    window.ckSuggestUrl = "{{ route('search.suggest', [], false) }}";
    window.ckSearchUrlBase = "{{ route('single.coupon.search', [], false) }}";
    window.ckDebounceTimer = null;
    window.ckInitialItemsHtml = null;
    window.ckInitialHeroState = null;

    function escapeHtml(text) {
        if (!text) return '';
        return String(text).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function escapeAttr(text) {
        if (!text) return '';
        return String(text).replace(/"/g, '&quot;');
    }

    function highlightMatch(text, query) {
        if (!text || !query) return escapeHtml(text || '');
        var q = String(query).trim();
        if (!q) return escapeHtml(text);
        var idx = text.toLowerCase().indexOf(q.toLowerCase());
        if (idx === -1) return escapeHtml(text);
        var before = escapeHtml(text.substring(0, idx));
        var match = escapeHtml(text.substring(idx, idx + q.length));
        var after = escapeHtml(text.substring(idx + q.length));
        return before + '<strong style="font-weight: 700; color: #0f172a;">' + match + '</strong>' + after;
    }

    function getElements() {
        return {
            input: document.getElementById('headerSearchInput') || document.querySelector('.hero-search-bar input'),
            box: document.getElementById('searchRecommendationBox'),
            container: document.getElementById('heroSearchBarContainer'),
            colHeader: document.getElementById('ckColHeader'),
            itemsList: document.getElementById('ckItemsList'),
            seeMoreBtn: document.getElementById('ckSeeMoreBtn'),
            searchEmpty: document.getElementById('ckSearchEmpty'),
            loading: document.getElementById('searchRecLoading'),
            heroCard: document.getElementById('ckHeroCard'),
            heroImg: document.getElementById('ckHeroImg'),
            heroSubtitle: document.getElementById('ckHeroSubtitle')
        };
    }

    window.ckInitInitialState = function() {
        var els = getElements();
        if (els.itemsList && window.ckInitialItemsHtml === null) {
            window.ckInitialItemsHtml = els.itemsList.innerHTML;
        }
        if (window.ckInitialHeroState === null && els.heroCard) {
            window.ckInitialHeroState = {
                name: 'Flipkart',
                image: els.heroImg ? els.heroImg.getAttribute('src') : '',
                subtitle: els.heroSubtitle ? els.heroSubtitle.textContent.trim() : 'Up To 3% Cashback',
                url: els.heroCard ? els.heroCard.getAttribute('href') : '#'
            };
        }
    };

    window.ckUpdateHeroPreview = function(name, image, subtitle, url) {
        var els = getElements();
        if (els.heroImg) {
            if (image) {
                els.heroImg.src = image;
                els.heroImg.alt = name || '';
                els.heroImg.style.display = 'block';
            } else {
                els.heroImg.style.display = 'none';
            }
        }
        if (els.heroSubtitle) {
            if (name && name.toLowerCase() === 'amazon') {
                els.heroSubtitle.textContent = 'Visit Amazon';
            } else if (subtitle && subtitle.trim().length > 0) {
                els.heroSubtitle.textContent = subtitle;
            } else if (name) {
                els.heroSubtitle.textContent = 'Visit ' + name;
            } else {
                els.heroSubtitle.textContent = 'Visit Store';
            }
        }
        if (els.heroCard && url) {
            els.heroCard.href = url;
        }
    };

    window.ckRestoreInitial = function() {
        window.ckInitInitialState();
        var els = getElements();
        if (els.colHeader) {
            els.colHeader.style.display = 'block';
            els.colHeader.textContent = 'Trending Deals:';
        }
        if (els.itemsList) {
            els.itemsList.style.display = 'flex';
            if (window.ckInitialItemsHtml) {
                els.itemsList.innerHTML = window.ckInitialItemsHtml;
            }
        }
        if (els.seeMoreBtn) {
            els.seeMoreBtn.style.display = 'none';
            els.seeMoreBtn.classList.remove('show');
        }
        if (els.searchEmpty) els.searchEmpty.style.display = 'none';
        if (els.loading) els.loading.style.display = 'none';
        if (window.ckInitialHeroState) {
            window.ckUpdateHeroPreview(
                window.ckInitialHeroState.name,
                window.ckInitialHeroState.image,
                window.ckInitialHeroState.subtitle,
                window.ckInitialHeroState.url
            );
        }
    };

    window.ckFilterLocalResults = function(query) {
        var q = (query || '').trim().toLowerCase();
        if (!q) return [];

        var exactStores = [];
        var startsWithStores = [];
        var containsStores = [];

        (window.ckLocalStores || []).forEach(function(s) {
            var sName = (s.name || '').toLowerCase();
            if (sName === q) {
                exactStores.push(s);
            } else if (sName.startsWith(q)) {
                startsWithStores.push(s);
            } else if (sName.includes(q)) {
                containsStores.push(s);
            }
        });

        // Sort startsWith stores so Amazon & shorter brand names match first on 'a', 'am', 'ama'
        startsWithStores.sort(function(a, b) {
            var aLower = (a.name || '').toLowerCase();
            var bLower = (b.name || '').toLowerCase();
            if (aLower === 'amazon') return -1;
            if (bLower === 'amazon') return 1;
            return aLower.length - bLower.length;
        });

        var matchedStores = exactStores.concat(startsWithStores).concat(containsStores);

        var matchedCoupons = [];
        (window.ckLocalCoupons || []).forEach(function(c) {
            var cTitle = (c.title || '').toLowerCase();
            var cName = (c.name || '').toLowerCase();
            if (cTitle.includes(q) || cName.includes(q)) {
                matchedCoupons.push(c);
            }
        });

        return matchedStores.concat(matchedCoupons).slice(0, 10);
    };

    window.ckRenderResults = function(results, query) {
        var els = getElements();
        // In CashKaro, Trending Deals header is hidden when search results are shown
        if (els.colHeader) {
            els.colHeader.style.display = 'none';
        }
        if (els.seeMoreBtn) {
            els.seeMoreBtn.href = window.ckSearchUrlBase + '?search=' + encodeURIComponent(query);
            els.seeMoreBtn.style.display = 'flex';
            els.seeMoreBtn.classList.add('show');
        }

        if (results && results.length > 0) {
            if (els.searchEmpty) els.searchEmpty.style.display = 'none';
            if (els.itemsList) {
                els.itemsList.style.display = 'flex';
                els.itemsList.innerHTML = results.map(function(item) {
                    return '<a href="' + escapeAttr(item.url) + '" class="ck-list-item"' +
                        ' data-name="' + escapeAttr(item.name) + '"' +
                        ' data-image="' + escapeAttr(item.image) + '"' +
                        ' data-subtitle="' + escapeAttr(item.subtitle) + '"' +
                        ' data-url="' + escapeAttr(item.url) + '"' +
                        ' data-tag="' + escapeAttr(item.tag) + '">' +
                        '<span class="ck-item-title">' + highlightMatch(item.title || item.name, query) + '</span>' +
                        '<span class="ck-item-tag">' + escapeHtml(item.tag) + '</span>' +
                    '</a>';
                }).join('');

                // HERO CARD UPDATES DYNAMICALLY ONLY ON SEARCH (NO HOVER JUMPING)
                var first = results[0];
                window.ckUpdateHeroPreview(first.name, first.image, first.subtitle, first.url);
            }
        } else {
            if (els.itemsList) els.itemsList.innerHTML = '';
            if (els.searchEmpty) els.searchEmpty.style.display = 'block';
            if (els.seeMoreBtn) {
                els.seeMoreBtn.style.display = 'none';
                els.seeMoreBtn.classList.remove('show');
            }
        }
    };

    window.ckShowHeaderDropdown = function(val) {
        window.ckInitInitialState();
        var els = getElements();
        if (els.box) {
            els.box.classList.add('active');
            els.box.style.display = 'block';
        }
        var query = (val !== undefined && val !== null) ? String(val) : (els.input ? els.input.value : '');
        if (query.trim().length === 0) {
            window.ckRestoreInitial();
        } else {
            window.ckHandleHeaderSearch(query);
        }
    };

    window.ckHideHeaderDropdown = function() {
        var els = getElements();
        if (els.box) {
            els.box.classList.remove('active');
            els.box.style.display = 'none';
        }
    };

    window.ckHandleHeaderSearch = function(query) {
        window.ckInitInitialState();
        var els = getElements();
        if (els.box) {
            els.box.classList.add('active');
            els.box.style.display = 'block';
        }

        var val = (query !== undefined && query !== null) ? String(query).trim() : (els.input ? els.input.value.trim() : '');
        clearTimeout(window.ckDebounceTimer);

        if (val.length === 0) {
            window.ckRestoreInitial();
            return;
        }

        // 1. INSTANT 0ms local match (Never freezes or waits for network!)
        var instantMatches = window.ckFilterLocalResults(val);
        if (instantMatches.length > 0) {
            window.ckRenderResults(instantMatches, val);
        } else {
            window.ckRenderResults([], val);
        }

        // 2. Background AJAX fetch to enrich / supplement results
        if (els.loading) els.loading.style.display = 'block';

        window.ckDebounceTimer = setTimeout(function() {
            fetch(window.ckSuggestUrl + '?search=' + encodeURIComponent(val))
                .then(function(res) { return res.json(); })
                .then(function(data) {
                    var curEls = getElements();
                    if (curEls.loading) curEls.loading.style.display = 'none';

                    // Verify query hasn't changed while network was in flight
                    var currentVal = curEls.input ? curEls.input.value.trim() : '';
                    if (currentVal.toLowerCase() !== val.toLowerCase()) return;

                    var allResults = [];
                    if (data.stores && data.stores.length > 0) {
                        data.stores.forEach(function(s) {
                            allResults.push({
                                name: s.name,
                                title: s.title || s.name,
                                image: s.image,
                                url: s.url,
                                tag: s.tag || 'in Stores',
                                subtitle: s.subtitle || 'Visit Store & Earn Cashback'
                            });
                        });
                    }
                    if (data.coupons && data.coupons.length > 0) {
                        data.coupons.forEach(function(c) {
                            allResults.push({
                                name: c.name || c.store_name || c.title,
                                title: c.title,
                                image: c.image || '',
                                url: c.url,
                                tag: c.tag || 'in Products',
                                subtitle: c.subtitle || c.title
                            });
                        });
                    }
                    if (allResults.length > 0) {
                        window.ckRenderResults(allResults, val);
                    } else if (instantMatches.length === 0) {
                        window.ckRenderResults([], val);
                    }
                })
                .catch(function() {
                    var curEls = getElements();
                    if (curEls.loading) curEls.loading.style.display = 'none';
                });
        }, 120);
    };

    function setupSearchDropdown() {
        window.ckInitInitialState();

        var els = getElements();
        if (els.input) {
            els.input.addEventListener('focus', function() { window.ckShowHeaderDropdown(this.value); });
            els.input.addEventListener('click', function() { window.ckShowHeaderDropdown(this.value); });
            els.input.addEventListener('input', function() { window.ckHandleHeaderSearch(this.value); });
            els.input.addEventListener('keyup', function(e) {
                if (e.key === 'Escape') return;
                window.ckHandleHeaderSearch(this.value);
            });
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            var els = getElements();
            if (els.container && !els.container.contains(e.target)) {
                window.ckHideHeaderDropdown();
            }
        });

        // Global Event Delegation strictly for header search input
        document.addEventListener('input', function(e) {
            if (e.target && (e.target.id === 'headerSearchInput' || (e.target.closest && e.target.closest('.hero-search-bar')))) {
                window.ckHandleHeaderSearch(e.target.value);
            }
        });

        // Keyboard Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                window.ckHideHeaderDropdown();
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', setupSearchDropdown);
    } else {
        setupSearchDropdown();
    }

    // CashKaro Drawer open/close controls and background scroll lock
    function initDrawerControls() {
        var ham = document.querySelector('.sidebar-menu-show-hide');
        var sidebar = document.querySelector('.sidebar-menu-wrapper');
        var overlay = document.querySelector('.sidebar-overlay');
        var closeBtns = document.querySelectorAll('.close-hide-show');

        function openDrawer(e) {
            if (e && e.preventDefault) e.preventDefault();
            if (sidebar) sidebar.classList.add('show');
            if (overlay) overlay.classList.add('show');
            document.body.classList.add('drawer-open');
        }

        function closeDrawer(e) {
            if (e && e.preventDefault) e.preventDefault();
            if (sidebar) sidebar.classList.remove('show');
            if (overlay) overlay.classList.remove('show');
            document.body.classList.remove('drawer-open');
        }

        if (ham) ham.addEventListener('click', openDrawer);
        if (overlay) overlay.addEventListener('click', closeDrawer);
        closeBtns.forEach(function(btn) {
            btn.addEventListener('click', closeDrawer);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initDrawerControls);
    } else {
        initDrawerControls();
    }
})();
</script>

