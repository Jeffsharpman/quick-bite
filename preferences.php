<?php
$title = 'QuickBite - Preferences';
require_once 'layout/header.php';?>

  <main class="profile-page">
    <section class="profile-section container">
      <header class="page-header">
        <h1>Preferences</h1>
        <p>App settings & notifications</p>
      </header>

      <div class="toggle-group">
        <label class="toggle">
          <input type="checkbox" checked>
          <span class="slider"></span>
          Push Notifications
        </label>

        <label class="toggle">
          <input type="checkbox">
          <span class="slider"></span>
          Email Promotions
        </label>

        <label class="toggle">
          <input type="checkbox" checked>
          <span class="slider"></span>
          Dark Mode
        </label>
      </div>

      <button class="btn-primary">Save Preferences</button>
    </section>
  </main>

 <?php
require_once 'layout/footer.php';?>