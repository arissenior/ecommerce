<?php
// Navigation supplémentaire si nécessaire
?>
<div class="bg-light p-3 mb-4">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="/ecommerce/pages/index.php">Accueil</a></li>
                        <?php 
                        // Ajouter des éléments de breadcrumb dynamiques selon la page
                        if (isset($breadcrumbs)) {
                            foreach ($breadcrumbs as $breadcrumb) {
                                echo '<li class="breadcrumb-item">' . $breadcrumb . '</li>';
                            }
                        }
                        ?>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>