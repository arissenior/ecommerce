<?php
require_once '../includes/config/database.php';
require_once '../includes/functions/auth.php';
require_once '../includes/functions/helpers.php';
require_once '../includes/classes/User.php';
require_once '../includes/templates/header.php';

$error = '';

if ($_POST) {
    $database = new Database();
    $db = $database->getConnection();
    $user = new User($db);
    
    $user->email = sanitize($_POST['email']);
    $user->password = sanitize($_POST['password']);
    $user->first_name = sanitize($_POST['first_name']);
    $user->last_name = sanitize($_POST['last_name']);
    
    if ($user->register()) {
        header("Location: /ecommerce/pages/login.php?message=Inscription réussie");
        exit;
    } else {
        $error = "Erreur lors de l'inscription. L'email existe peut-être déjà.";
    }
}
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-center">Inscription</h3>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="post">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="first_name" class="form-label">Prénom</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="last_name" class="form-label">Nom</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Mot de passe</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">S'inscrire</button>
                    </form>
                    
                    <div class="text-center mt-3">
                        <p>Déjà un compte ? <a href="/ecommerce/pages/login.php">Se connecter</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/templates/footer.php'; ?>