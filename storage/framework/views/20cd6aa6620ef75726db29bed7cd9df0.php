<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.css">
    <script src="bootstrap-5.0.2-dist/js/bootstrap.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <title><?php echo $__env->yieldContent('title'); ?></title>
</head>
<body>
<nav class="navbar navbar-expand-lg shadow-sm"
     style="background: #041c41;">
  <div class="container">

    <a href="#" class="navbar-brand"
         style="color: #fff; font-weight: bold; font-size: 1.5rem; letter-spacing: 1px; transition: transform 0.3s ease;"
         onmouseover="this.style.transform='scale(1.05)';"
         onmouseout="this.style.transform='scale(1)';">
        Vex Transport
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            style="border-color: rgba(255,255,255,0.3);">
      <span class="navbar-toggler-icon"
            style="background-image: url('data:image/svg+xml;charset=utf8,%3Csvg viewBox=\'0 0 30 30\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cpath stroke=\'rgba%28255,255,255,0.9%29\' stroke-width=\'2\' d=\'M4 7h22M4 15h22M4 23h22\'/%3E%3C/svg%3E');">
      </span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav align-items-center">

        <li class="nav-item">
          <a class="nav-link active" href="<?php echo e(route('index')); ?>"
             style="color: #ffffffcc; margin-left: 1rem; transition: all 0.3s ease;"
             onmouseover="this.style.color='#ffffff'; this.style.transform='scale(1.05)'"
             onmouseout="this.style.color='#ffffffcc'; this.style.transform='scale(1)'">
            Accueil
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="<?php echo e(route('reservations')); ?>"
             style="color: #ffffffcc; margin-left: 1rem; transition: all 0.3s ease;"
             onmouseover="this.style.color='#ffffff'; this.style.transform='scale(1.05)'"
             onmouseout="this.style.color='#ffffffcc'; this.style.transform='scale(1)'">
             Réservation
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="<?php echo e(route('categories')); ?>"
             style="color: #ffffffcc; margin-left: 1rem; transition: all 0.3s ease;"
             onmouseover="this.style.color='#ffffff'; this.style.transform='scale(1.05)'"
             onmouseout="this.style.color='#ffffffcc'; this.style.transform='scale(1)'">
            Bus
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="<?php echo e(route('A_Propos')); ?>"
             style="color: #ffffffcc; margin-left: 1rem; transition: all 0.3s ease;"
             onmouseover="this.style.color='#ffffff'; this.style.transform='scale(1.05)'"
             onmouseout="this.style.color='#ffffffcc'; this.style.transform='scale(1)'">
            À propos
          </a>
        </li>

        <li class="nav-item">
            <a class="btn d-flex align-items-center" href="connexion.html"
            style="margin-left: 1rem; padding: 0.4rem 1rem; border-radius: 20px;
            background-color: #ffffff; color: #0d6efd; font-weight: bold;
            transition: all 0.3s ease;"
            onmouseover="this.style.backgroundColor='#e6e6e6'; this.style.color='#0a58ca';"
            onmouseout="this.style.backgroundColor='#ffffff'; this.style.color='#0d6efd';">
        <i class="bi bi-person-fill me-2"></i> Connexion
       </a>

         
        </li>

      </ul>
    </div>
  </div>
</nav>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.min.js"></script>
</body>
</html><?php /**PATH C:\xampp\htdocs\Vex_Transport\resources\views/templates/header.blade.php ENDPATH**/ ?>