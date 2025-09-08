

<?php $__env->startSection('title', 'Accueil'); ?>

<?php $__env->startSection('content'); ?>

<style>
    .carousel-inner img {
    width: 100%;          /* Occupe 100% de la largeur disponible */
    height: 85vh;         /* Occupe 100% de la hauteur disponible */
    /*object-fit: cover;     /* Couvre toute la zone sans déformation */
    display: block;       /* Évite les espaces blancs sous l'image */
    margin: 0 auto;       /* Centre horizontalement */
}
</style>

<div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="images/bus.webp" class="d-block  w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="images/img2.jpg" class="d-block  w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="images/img3.jpg" class="d-block  w-100" alt="...">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

<br>
<div class="d-flex justify-content-center">
<p style="font-weight: bold; font-size: 25px;">"Le monde est vaste, votre voyage commence ici !"</p>
</div>
<hr style=" margin: 20px auto; height: 3px;color: black; width: 60%;">

<h3 style="display: flex; justify-content: center; font-weight: bold; font-size: 35px; text-decoration: underline;">Nos services</h3>

<div class="container d-flex justify-content-between mt-5">
    <div class="card shadow-lg" style="width: 18rem;">
        <a href="<?php echo e(route('reservations')); ?>">
          <img src="images/img1.jpg" class="card-img-top" alt="désolé">
        </a>
        <div class="card-body">
          <h5 class="card-title">Réservation</h5>
        </div>
      </div>
      

      <div class="card shadow-lg" style="width: 18rem;">
        <a href="reservation.html">
          <img src="images/img5.jpg" class="card-img-top" alt="désolé">
        </a>
        <div class="card-body">
          <h5 class="card-title">Expédition</h5>
        </div>
      </div>

      <div class="card shadow-lg" style="width: 18rem;">
        <a href="<?php echo e(route('location')); ?>">
          <img src="images/img2.jpg" class="card-img-top" alt="désolé">
        </a>
        <div class="card-body">
          <h5 class="card-title">Location de bus</h5>
        </div>
      </div>
</div>

<br><br>
<h3 style="display: flex; justify-content: center; font-weight: bold; font-size: 25px; text-decoration: underline;">Mot du directeur :</h3>

<div class="card shadow-lg mt-4" style="max-width: 1000px; margin:auto;">
  <div class="row g-0">
    <div class="col-md-4">
      <img src="images/direc.png" class="img-fluid rounded-start" alt="">
    </div>
    <div class="col-md-8">
      <div class="card-body">
        <h5 class="card-title">Directeur de VEX</h5>
        <p class="card-text">Lorem ipsum dolor, sit amet consectetur adipisicing elit. At error similique exercitationem ratione saepe, nobis officiis, natus nesciunt cumque nulla, maxime dignissimos debitis est fugiat. Blanditiis vero illum dolor quam?</p>
        <p class="card-text"><small class="text-muted">Last updated 3 mins ago</small></p>
      </div>
    </div>
  </div>
</div>

<h3></h3>
<br>
<h3 style="display: flex; justify-content: center; font-weight: bold; font-size: 35px;">Partenaires</h3>
<marquee class="mt-2 d-flex justify-content-between">
    <img style="max-width: 150px; max-height: 150px;" src="images/logo1.png" alt="">
    <img style="max-width: 150px; max-height: 150px;" src="images/logo2.png" alt="">
    <img style="max-width: 150px; max-height: 150px;" src="images/logo3.png" alt="">
    <img style="max-width: 150px; max-height: 150px;" src="images/logo4.png" alt="">
</marquee>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('templates.template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Vex_Transport\resources\views/index.blade.php ENDPATH**/ ?>