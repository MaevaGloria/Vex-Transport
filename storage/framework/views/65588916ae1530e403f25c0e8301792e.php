

<?php $__env->startSection('title', 'Categories'); ?>

<?php $__env->startSection('content'); ?>

<div class="container mt-5">
    <h2 class="text-center mb-4 text-primary">Nos Catégories de Bus</h2>
    <div class="row g-4">

        <!-- Bus Économique -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <img src="images/cat1.jpg" class="card-img-top" alt="Bus économique">
                <div class="card-body">
                    <h5 class="card-title">Économique</h5>
                    <p class="card-text">Un service abordable pour les petits budgets.</p>
                    <ul class="list-unstyled">
                        <li>✔️ Sièges standards</li>
                        <li>✔️ Ventilation manuelle</li>
                        <li>✔️ 1 bagage inclus</li>
                        <li>✔️ Départs réguliers</li>
                    </ul>
                    <span class="badge bg-success">Prix moyen : 5 000 FCFA</span>
                </div>
            </div>
        </div>

        <!-- Bus Business -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <img src="images/cat2.jpg" class="card-img-top" style="max-height: 236px;" alt="Bus business">
                <div class="card-body">
                    <h5 class="card-title">Business</h5>
                    <p class="card-text">Un bon compromis entre confort et prix.</p>
                    <ul class="list-unstyled">
                        <li>✔️ Sièges confortables et inclinables</li>
                        <li>✔️ Climatisation</li>
                        <li>✔️ Wi-Fi gratuit</li>
                        <li>✔️ 2 bagages inclus</li>
                    </ul>
                    <span class="badge bg-warning text-dark">Prix moyen : 10 000 FCFA</span>
                </div>
            </div>
        </div>

        <!-- Bus VIP -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <img src="images/cat3.jpg" class="card-img-top" style="max-height: 236px;" alt="Bus VIP">
                <div class="card-body">
                    <h5 class="card-title">VIP</h5>
                    <p class="card-text">L'expérience de voyage la plus luxueuse.</p>
                    <ul class="list-unstyled">
                        <li>✔️ Sièges en cuir ultra-confort</li>
                        <li>✔️ Écrans individuels</li>
                        <li>✔️ Repas & boissons servis</li>
                        <li>✔️ Climatisation premium</li>
                        <li>✔️ 3 bagages inclus</li>
                    </ul>
                    <span class="badge bg-danger">Prix moyen : 20 000 FCFA</span>
                </div>
            </div>
        </div>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('templates.template', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Vex_Transport\resources\views/categories.blade.php ENDPATH**/ ?>