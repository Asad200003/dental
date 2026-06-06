<style>
    /* Navigation Wrapper */
    .mobile-bottom-nav { 
        position: fixed; 
        bottom: 0; 
        left: 0; 
        right: 0; 
        height: 70px; 
        background: #ffffff; 
        display: flex; 
        align-items: center; 
        justify-content: space-between; 
        box-shadow: 0 -5px 20px rgba(0,0,0,0.08); 
        z-index: 9999; 
        border-top: 1px solid #f1f1f1;
        padding-bottom: env(safe-area-inset-bottom);
        padding-left: 5px;
        padding-right: 5px;
    }

    /* Items Container */
    .nav-item-container {
        flex: 1;
        width: 20%;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .nav-item-mobile { 
        text-align: center; 
        color: #94a3b8; 
        text-decoration: none !important; 
        font-size: 10px; 
        font-weight: 700;
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 100%;
        border: none;
        background: none;
    }

    .nav-item-mobile i { 
        font-size: 22px; 
        margin-bottom: 2px;
        transition: 0.2s;
    }
    
    .nav-item-mobile.active { 
        color: #0d6efd; 
    }

    /* Floating Plus Button */
    .plus-container {
        flex: 1;
        width: 20%;
        display: flex;
        justify-content: center;
        position: relative;
    }

    .btn-add-float { 
        width: 54px; 
        height: 54px; 
        background: #0d6efd; 
        color: #fff !important; 
        border-radius: 50%; 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        font-size: 26px; 
        box-shadow: 0 4px 15px rgba(13, 110, 253, 0.4); 
        position: absolute;
        top: -45px; 
        border: 4px solid #f0f2f5; 
        text-decoration: none;
    }
</style>

<div class="mobile-bottom-nav">
    <?php $current_page = basename($_SERVER['PHP_SELF']); ?>

    <div class="nav-item-container">
        <a href="./" class="nav-item-mobile <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
            <i class="bi bi-house-door-fill"></i>
            <span>Home</span>
        </a>
    </div>

    <div class="nav-item-container">
        <a href="manage" class="nav-item-mobile <?php echo ($current_page == 'manage.php') ? 'active' : ''; ?>">
            <i class="bi bi-grid-fill"></i>
            <span>Manage</span>
        </a>
    </div>

    <div class="plus-container">
        <a href="add_appointment" class="btn-add-float">
            <i class="bi bi-plus-lg"></i>
        </a>
    </div>

    <div class="nav-item-container">
        <a href="summary" class="nav-item-mobile <?php echo ($current_page == 'summary.php') ? 'active' : ''; ?>">
            <i class="bi bi-bar-chart-fill"></i>
            <span>Stats</span>
        </a>
    </div>

    <div class="nav-item-container">
        <a href="change_password" class="nav-item-mobile <?php echo ($current_page == 'change_password.php') ? 'active' : ''; ?>">
            <i class="bi bi-person-circle"></i>
            <span>Profile</span>
        </a>
    </div>
</div>