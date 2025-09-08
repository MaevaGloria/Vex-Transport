

<?php $__env->startSection('title', 'A_Propos'); ?>

<?php $__env->startSection('content'); ?>
<section id="a-propos" class="bg-light">
    <div class="container">
      <h1 class="text-center animate-title">À propos de VEX Transport</h1>
      <div class="row align-items-center mb-5">
        <div class="col-md-6 mb-4 mb-md-0">
          <img src="images/cat1.jpg" alt="Un bus VEX Transport" class="img-fluid rounded shadow">
        </div>
        <div class="col-md-6">
          <p>
            VEX Transport est une entreprise leader dans le domaine du transport de passagers et de marchandises.
            Depuis plus de 10 ans, nous mettons à disposition des solutions de mobilité adaptées, fiables et sécurisées.
          </p>
          <p>
            Nos véhicules modernes, notre personnel qualifié et notre sens du service font de VEX un acteur incontournable du secteur.
          </p>
        </div>
      </div>

      <!-- Galerie d’images -->
       <br>
       <br>

       
      <h1 class="text-center animate-title">Galerie d'image de VEX TRANSPORT</h1>

      <br>
      <br>
      <div class="row text-center">
        <div class="col-6 col-md-3 mb-4">
          <img src="images/cat3.jpg" alt="Intérieure du bus VEX Transport" class="img-fluid rounded shadow-sm gallery-img">
        </div>
        <div class="col-6 col-md-3 mb-4">
          <img src="images/siege.jpg" alt="Staff VEX Transport" class="img-fluid rounded shadow-sm gallery-img">
        </div>
        <div class="col-6 col-md-3 mb-4">
          <img src="images/cat2.jpg" alt="Parc de bus VEX Transport" class="img-fluid rounded shadow-sm gallery-img">
        </div>
        <div class="col-6 col-md-3 mb-4">
          <img src="images/OIP.jpeg" alt="Logo VEX Transport" class="img-fluid rounded shadow-sm gallery-img">
        </div>
      </div>
      <div class="text-right mt-4">
            <a href="#!" class="btn btn-primary btn-lg shadow-sm see-more-btn">Voir plus</a>
        </div>
    </div>
  </section>
  <?php $__env->stopSection(); ?>
<?php echo $__env->make('templates.template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Vex_Transport\resources\views/A_Propos.blade.php ENDPATH**/ ?>