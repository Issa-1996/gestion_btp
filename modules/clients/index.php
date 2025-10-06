<?php
require_once __DIR__ . '/../../config/init.php';
require_once __DIR__ . '/../../includes/header.php';

// Fonction helper pour gérer les valeurs nulles avec htmlspecialchars
function safeHtml($value) {
    return $value !== null ? htmlspecialchars($value, ENT_QUOTES, 'UTF-8') : '';
}

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: /btp/auth/login.php');
    exit;
}

// Récupérer la liste des clients depuis la base de données
$query = "SELECT * FROM clients ORDER BY name";
$stmt = $pdo->query($query);
$clients = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Liste des clients</h2>
        <a href="/btp/modules/clients/ajouter.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Ajouter un client
        </a>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($_SESSION['success']); ?>
            <?php unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($_SESSION['error']); ?>
            <?php unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <?php if (count($clients) > 0): ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <!-- <th>Prénom</th> -->
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($clients as $client): ?>
                        <tr>
                            <td><?= safeHtml($client['id']); ?></td>
                            <td><?= safeHtml($client['name']); ?></td>
                            <!-- <td><?= safeHtml($client['prenom']); ?></td> -->
                            <td><?= safeHtml($client['email']); ?></td>
                            <td><?= safeHtml($client['phone']); ?></td>
                            <td>
                                <a href="/btp/modules/clients/modifier.php?id=<?= $client['id']; ?>" class="btn btn-sm btn-warning" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="/btp/modules/clients/supprimer.php?id=<?= $client['id']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   title="Supprimer"
                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce client ? Cette action est irréversible.');">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            Aucun client n'a été trouvé. Commencez par <a href="/btp/modules/clients/ajouter.php">ajouter un client</a>.
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
