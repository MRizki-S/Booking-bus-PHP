<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Admin - Booking Bus</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #f5f7fa 0%, #e4e9f2 100%);
      min-height: 100vh;
    }

    /* Sidebar */
    #wrapper {
      display: flex;
      min-height: 100vh;
      overflow-x: hidden;
    }

    #sidebar-wrapper {
      width: 280px;
      background: linear-gradient(180deg, #1e3c72 0%, #2a5298 50%, #1e3c72 100%);
      color: white;
      transition: all 0.3s ease-in-out;
      box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
      position: relative;
      z-index: 1000;
    }

    .sidebar-heading {
      font-size: 1.5rem;
      font-weight: 700;
      text-align: center;
      padding: 2rem 1.5rem;
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border-bottom: 2px solid rgba(255, 255, 255, 0.2);
      letter-spacing: 1px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
    }

    .sidebar-heading i {
      font-size: 2rem;
    }

    .list-group-item {
      background: transparent;
      color: rgba(255, 255, 255, 0.85);
      border: none;
      padding: 1rem 1.5rem;
      font-weight: 500;
      transition: all 0.3s ease;
      cursor: pointer;
      border-left: 4px solid transparent;
      margin: 0.3rem 0;
    }

    .list-group-item i {
      font-size: 1.2rem;
      width: 25px;
    }

    .list-group-item:hover {
      background: rgba(255, 255, 255, 0.15);
      color: #fff;
      padding-left: 2rem;
      border-left-color: #ffc107;
    }

    .list-group-item.active {
      background: rgba(255, 255, 255, 0.25);
      color: #fff;
      border-left-color: #ffc107;
      font-weight: 600;
    }

    /* Navbar */
    nav.navbar {
      background: #fff;
      box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
      padding: 1rem 2rem;
      backdrop-filter: blur(10px);
      border-bottom: 2px solid #f0f0f0;
    }

    .navbar-brand {
      font-size: 1.4rem;
      color: #1e3c72;
      font-weight: 700;
    }

    /* Content */
    #page-content-wrapper {
      flex: 1;
      width: 100%;
    }

    .content {
      padding: 2.5rem;
    }

    .page-title {
      color: #1e3c72;
      font-weight: 700;
      margin-bottom: 2rem;
      position: relative;
      display: inline-block;
    }

    .page-title::after {
      content: '';
      position: absolute;
      bottom: -8px;
      left: 0;
      width: 60px;
      height: 4px;
      background: linear-gradient(90deg, #1e3c72, #2a5298);
      border-radius: 2px;
    }

    /* Card Stats */
    .card-stat {
      border: none;
      border-radius: 16px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
      transition: all 0.3s ease;
      background: #fff;
      overflow: hidden;
      position: relative;
    }

    .card-stat::before {
      content: '';
      position: absolute;
      top: 0;
      right: 0;
      width: 100px;
      height: 100px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
      transform: translate(30%, -30%);
    }

    .card-stat:hover {
      transform: translateY(-8px);
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .stat-icon {
      width: 70px;
      height: 70px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
      font-size: 2rem;
    }

    .stat-content h6 {
      color: #6c757d;
      font-size: 0.9rem;
      font-weight: 500;
      margin-bottom: 0.5rem;
    }

    .stat-content h3 {
      color: #212529;
      font-weight: 700;
      font-size: 2.2rem;
    }

    /* Table Card */
    .table-card {
      border: none;
      border-radius: 16px;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
      background: #fff;
      overflow: hidden;
    }

    .table-card .card-header {
      background: linear-gradient(135deg, #1e3c72, #2a5298);
      color: white;
      font-weight: 600;
      padding: 1.2rem 1.5rem;
      border: none;
    }

    .table thead th {
      background: #f8f9fa;
      color: #495057;
      font-weight: 600;
      border: none;
      padding: 1rem;
      text-transform: uppercase;
      font-size: 0.85rem;
      letter-spacing: 0.5px;
    }

    .table tbody tr {
      transition: all 0.2s ease;
      border-bottom: 1px solid #f0f0f0;
    }

    .table tbody td {
      padding: 1rem;
      vertical-align: middle;
    }

    .badge {
      padding: 0.5rem 1rem;
      font-weight: 500;
      border-radius: 20px;
    }

    /* User Info */
    .user-info {
      display: flex;
      align-items: center;
      gap: 1rem;
      padding: 0.5rem 1rem;
      background: rgba(30, 60, 114, 0.05);
      border-radius: 25px;
    }

    .user-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: linear-gradient(135deg, #1e3c72, #2a5298);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: 600;
    }

    /* Responsive */
    .toggled #sidebar-wrapper {
      margin-left: -280px;
    }

    @media (max-width: 768px) {
      #sidebar-wrapper {
        margin-left: -280px;
      }

      #wrapper.toggled #sidebar-wrapper {
        margin-left: 0;
      }

      .content {
        padding: 1.5rem;
      }

      .navbar {
        padding: 1rem;
      }

      .stat-icon {
        width: 60px;
        height: 60px;
        font-size: 1.5rem;
      }

      .stat-content h3 {
        font-size: 1.8rem;
      }
    }

    /* Menu Toggle Button */
    #menu-toggle {
      border: 2px solid #1e3c72;
      color: #1e3c72;
      font-weight: 600;
      padding: 0.5rem 1rem;
      border-radius: 10px;
      transition: all 0.3s ease;
    }

    #menu-toggle:hover {
      background: #1e3c72;
      color: white;
      transform: scale(1.05);
    }

    /* Logout Button */
    .btn-logout {
      background: linear-gradient(135deg, #dc3545, #c82333);
      border: none;
      color: white;
      font-weight: 600;
      padding: 0.5rem 1.5rem;
      border-radius: 25px;
      transition: all 0.3s ease;
    }

    .btn-logout:hover {
      transform: scale(1.05);
      box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
      color: white;
    }
  </style>

  <!-- jquery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  
</head>

<body>

  <div id="wrapper">
    <!-- SIDEBAR -->
    <?php require_once '_sidebar.php'; ?>

    <!-- PAGE CONTENT -->
    <div id="page-content-wrapper">
      <!-- NAVBAR -->
      <?php require_once '_navbar.php'; ?>

      <!-- MAIN CONTENT -->
      <div class="content">