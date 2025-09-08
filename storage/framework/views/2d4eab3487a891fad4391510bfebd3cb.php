

<?php $__env->startSection('title', 'location'); ?>

<?php $__env->startSection('content'); ?>

<section class="py-5">
    <div class="container">
      <h2 class="text-center mb-4" style="color: #041c41;">Nos bus disponibles à la location</h2>
      <div class="row">
        <!-- Bus VIP -->
        <div class="col-md-4 mb-4">
          <div class="card h-100 shadow-sm">
            <div class="overflow-hidden" style="height: 200px;">
              <img src="images/ChatGPT Image 10 juin 2025, 09_16_37.png" class="w-100 h-100 object-fit-cover" alt="Bus VIP">
            </div>
            <div class="card-body">
              <h5 class="card-title">Bus VIP</h5>
              <p class="card-text">25 places • Climatisé • WiFi • Sièges confortables</p>
            </div>
          </div>
        </div>

        <!-- Bus Standard -->
        <div class="col-md-4 mb-4">
          <div class="card h-100 shadow-sm">
            <div class="overflow-hidden" style="height: 200px;">
              <img src="images/ChatGPT Image 10 juin 2025, 09_19_43.png" class="w-100 h-100 object-fit-cover" alt="Bus Standard">
            </div>
            <div class="card-body">
              <h5 class="card-title">Bus Standard</h5>
              <p class="card-text">40 places • Ventilation • Idéal pour groupes scolaires</p>
            </div>
          </div>
        </div>
        <!-- Mini Bus -->
        <div class="col-md-4 mb-4">
          <div class="card h-100 shadow-sm">
            <div class="overflow-hidden" style="height: 200px;">
              <img src="images/ChatGPT Image 10 juin 2025, 09_20_27.png" class="w-100 h-100 object-fit-cover" alt="Mini Bus ">
            </div>
            <div class="card-body">
              <h5 class="card-title">Mini Bus</h5>
              <p class="card-text">15 places • Compact • Économique et pratique</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FORMULAIRE LOCATION -->
  <section class="pb-5">
    <div class="container">
      <div class="card p-4 shadow-sm mx-auto" style="max-width: 700px;">
        <h3 class="text-center mb-4" style="color: #041c41;">Formulaire de location</h3>
        <form>
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="nom" class="form-label">Nom complet</label>
              <input type="text" class="form-control" id="nom" placeholder="Votre nom" required>
            </div>
            <div class="col-md-6">
              <label for="telephone" class="form-label">Téléphone</label>
              <input type="tel" class="form-control" id="telephone" placeholder="+237..." required>
            </div>
          </div>

          <div class="mb-3">
            <label for="email" class="form-label">Adresse email</label>
            <input type="email" class="form-control" id="email" placeholder="exemple@email.com" required>
          </div>

          <div class="row mb-3">
            <div class="col-md-6">
              <label for="dateDebut" class="form-label">Date de début</label>
              <input type="date" class="form-control" id="dateDebut" required>
            </div>
            <div class="col-md-6">
              <label for="dateFin" class="form-label">Date de fin</label>
              <input type="date" class="form-control" id="dateFin" required>
            </div>
          </div>

          <div class="mb-3">
            <label for="nombrePersonnes" class="form-label">Nombre de places</label>
            <input type="number" class="form-control" id="nombrePersonnes" min="1" required>
          </div>

          <div class="mb-3">
            <label for="typeBus" class="form-label">Type de bus</label>
            <select class="form-select" id="typeBus" required>
              <option value="">-- Sélectionnez un type --</option>
              <option value="vip">Bus VIP</option>
              <option value="standard">Bus Standard</option>
              <option value="mini">Mini Bus</option>
            </select>
          </div>

          <div class="mb-3">
            <label for="message" class="form-label">Message supplémentaire</label>
            <textarea class="form-control" id="message" rows="4" placeholder="Par exemple : destination, horaires..."></textarea>
          </div>

          <div class="text-end">
            <a href="paiement.html" class="btn btn-primary px-4">Envoyer</a>
          </div>
        </form>
        <a href="<?php echo e(route('index')); ?>" class="btn btn-primary mt-4"><i class="fas fa-arrow-left"></i> Retour</a>
      </div>
    </div>
  </section>
  <?php $__env->stopSection(); ?>

<?php echo $__env->make('templates.template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Vex_Transport\resources\views/location.blade.php ENDPATH**/ ?>