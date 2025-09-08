

<?php $__env->startSection('title', 'Reservation'); ?>

<?php $__env->startSection('content'); ?>

<form class="container mt-5 mb-5 p-4 border rounded shadow-sm" style="max-width: 700px; background-color: #f8f9fa;"> 
  <h4 class="mb-4 text-primary d-flex justify-content-center">Formulaire de réservation</h4><br>

  <div class="row mb-3">
    <div class="col-md-6">
        <label class="form-label">Lieu de départ</label>
        <select class="form-select" required>
          <option value="">Choisir</option>
          <option>Douala</option>
          <option>Yaoundé</option>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Destination</label>
        <select class="form-select" required>
          <option value="">Choisir</option>
          <option>Yaoundé</option>
          <option>Douala</option>
          <option>Bougnebel</option>
        </select>
    </div>
  </div>

  <div class="row mb-3">
    <div class="col-md-6">
      <label class="form-label">Classe</label>
      <select class="form-select" required>
        <option value="">Choisir</option>
        <option>Économique</option>
        <option>Business</option>
        <option>Première</option>
      </select>
    </div>
    <div class="col-md-6">
      <label class="form-label">Type de voyage</label>
      <select class="form-select" required>
        <option value="">Choisir</option>
        <option>Aller simple</option>
        <option>Aller-retour</option>
      </select>
    </div>
  </div>

  <div class="row mb-3">
    <div class="col-md-6">
        <label class="form-label">Date de départ</label>
        <input type="date" id="dateDepart" class="form-control" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Heure de départ</label>
          <select class="form-select" required>
            <option value="">Choisir</option>
            <option>06h</option>
            <option>08h</option>
            <option>12h</option>
            <option>14h</option>
            <option>18h</option>
            <option>20h</option>
          </select>
    </div>
  </div>

  <div class="row mb-3">
    <div class="col-md-6">
        <label class="form-label">Nombre de places</label>
        <input type="number" class="form-control" min="1" max="12" required>
        <small class="form-text text-muted">Places restantes : 12</small>
    </div>
    <div class="col-md-6">
        <label class="form-label">Nom</label>
        <input type="text" class="form-control" placeholder="Votre nom" required>
    </div>
  </div>

  <div class="mb-3">
    <label class="form-label">Prénom</label>
    <input type="text" class="form-control" placeholder="Votre prénom" required>
  </div>

  <div class="row mb-3">
    <div class="col-md-6">
      <label class="form-label">N° de téléphone</label>
      <input type="tel" class="form-control" placeholder="06 12 34 56 78" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">N° de CNI</label>
      <input type="text" class="form-control" placeholder="Identifiant CNI" required>
    </div>
  </div>

  <!-- Prix statique -->
  <div class="mt-4 mb-3">
    <h5 class="text-start text-success">Prix total : <strong>12 000 FCFA</strong></h5>
  </div>

  <div class="text-end">
    <a href="paiement.html" class="btn btn-primary px-4">Envoyer</a>
  </div>

</form>


<script>
    // Met la date d'aujourd'hui au format YYYY-MM-DD
    document.getElementById('date').valueAsDate = new Date();
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('templates.template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Vex_Transport\resources\views/reservation.blade.php ENDPATH**/ ?>