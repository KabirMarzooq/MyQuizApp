 <!-- partial -->
 <div class="container-fluid page-body-wrapper">
              <!-- partial:partials/_sidebar.html -->
        <nav class="sidebar sidebar-offcanvas" id="sidebar">
  <ul class="nav">
    <li class="nav-item nav-category">Main</li>
    <li class="nav-item">
      <a class="nav-link" href="./">
        <span class="icon-bg"><i class="mdi mdi-cube menu-icon"></i></span>
        <span class="menu-title">Dashboard</span>
      </a>
    </li>
    <li class="nav-item nav-category">Profile</li>
    <li class="nav-item">
      <a class="nav-link" href="profile.php">
        <span class="icon-bg"><i class="mdi mdi-crosshairs-gps menu-icon"></i></span>
        <span class="menu-title">Your Profile</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="update_profile.php">
        <span class="icon-bg"><i class="mdi mdi-contacts menu-icon"></i></span>
        <span class="menu-title">Edit Profile</span>
      </a>
    </li>
    <li class="nav-item">  
      <a class="nav-link" data-bs-toggle="collapse" href="#forms" aria-expanded="false" aria-controls="forms">
        <span class="icon-bg"><i class="mdi mdi-format-list-bulleted menu-icon"></i></span>
        <span class="menu-title">Check Results</span>
      </a>
    </li>
    <li class="nav-item nav-category">Past Questions</li>
    <li class="nav-item">
      <a class="nav-link" href="past_questions.php">
        <span class="icon-bg"><i class="mdi mdi-chart-bar menu-icon"></i></span>
        <span class="menu-title">View Past Questions</span>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" data-bs-toggle="collapse" href="#tables" aria-expanded="false" aria-controls="tables">
        <span class="icon-bg"><i class="mdi mdi-table-large menu-icon"></i></span>
        <span class="menu-title">Take Quiz</span>
      </a>
    </li>
    
    <li class="nav-item nav-category">Performance</li>
    <li class="nav-item">
      <a class="nav-link" href="performance.php">
        <span class="icon-bg"><i class="mdi mdi-lock menu-icon"></i></span>
        <span class="menu-title">Check Performance</span>
      </a>
    </li>
    <li class="nav-item documentation-link">
      <a class="nav-link" href="#">
        <span class="icon-bg">
          <i class="mdi mdi-file-document menu-icon"></i>
        </span>
        <span class="menu-title">Leaderboard</span>
      </a>
    </li>
    <li class="nav-item sidebar-user-actions">
      <div class="user-details">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="d-flex align-items-center">
              <div class="sidebar-profile-img">
                <img src="assets/users/<?php echo $ft['img']; ?>" alt="image" style="width: 30px; height: 30px; border-radius: 50%;">
              </div>
              <div class="sidebar-profile-text">
                <p class="mb-1"><?php echo $ft['firstname'] .' '. $ft['other_names']; ?></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </li>
    <li class="nav-item sidebar-user-actions">
      <div class="sidebar-user-menu">
        <a href="update_profile.php" class="nav-link"><i class="mdi mdi-weather-sunny menu-icon"></i>
          <span class="menu-title">Settings</span>
        </a>
      </div>
    </li>
    <li class="nav-item sidebar-user-actions">
      <div class="sidebar-user-menu">
        <a href="logout.php" class="nav-link"><i class="mdi mdi-logout menu-icon"></i>
          <span class="menu-title">Log Out</span></a>
      </div>
    </li>
  </ul>
</nav>