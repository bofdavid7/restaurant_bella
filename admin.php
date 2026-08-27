<?php
session_start();

require __DIR__ . '/config.php';

$ADMIN_PASSWORD = 'Bella2026!';

/* CONNEXION */
if (isset($_POST['login'])) {
    $password = $_POST['password'] ?? '';

    if (hash_equals($ADMIN_PASSWORD, $password)) {
        $_SESSION['bella_admin'] = true;
        header('Location: admin.php');
        exit;
    }

    $login_error = 'Mot de passe incorrect.';
}

/* DÉCONNEXION */
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

/* PAGE LOGIN */
if (empty($_SESSION['bella_admin'])):
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Bella — Administration</title>

<style>
*{box-sizing:border-box}

body{
    margin:0;
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    background:#3d2418;
    font-family:Arial,sans-serif;
}

.login{
    width:90%;
    max-width:420px;
    background:#f7f1e7;
    padding:40px;
    border-radius:18px;
    box-shadow:0 20px 50px rgba(0,0,0,.35);
}

.logo{
    font-size:38px;
    font-weight:bold;
}

.logo span{
    color:#8b4a2f;
}

h1{
    margin-bottom:8px;
}

input{
    width:100%;
    padding:15px;
    margin:10px 0 20px;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:16px;
}

button{
    width:100%;
    padding:15px;
    border:0;
    border-radius:8px;
    background:#754025;
    color:white;
    font-size:16px;
    font-weight:bold;
}

.error{
    background:#ffdede;
    color:#9b0000;
    padding:12px;
    border-radius:8px;
    margin:15px 0;
}
</style>
</head>

<body>

<div class="login">

    <div class="logo">BELLA<span>.</span></div>

    <h1>Administration</h1>

    <p>Connectez-vous pour gérer le restaurant.</p>

    <?php if (!empty($login_error)): ?>
        <div class="error">
            <?= htmlspecialchars($login_error) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <input
            type="password"
            name="password"
            placeholder="Mot de passe"
            required
        >

        <button type="submit" name="login">
            Se connecter
        </button>

    </form>

</div>

</body>
</html>
<?php
exit;
endif;


/* ACTIONS */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int)($_POST['id'] ?? 0);

    if ($id > 0) {

        if (isset($_POST['confirm'])) {

            $stmt = $pdo->prepare(
                "UPDATE reservations
                 SET status='confirmed'
                 WHERE id=?"
            );

            $stmt->execute([$id]);
        }

        elseif (isset($_POST['cancel'])) {

            $stmt = $pdo->prepare(
                "UPDATE reservations
                 SET status='cancelled'
                 WHERE id=?"
            );

            $stmt->execute([$id]);
        }

        elseif (isset($_POST['delete'])) {

            $stmt = $pdo->prepare(
                "DELETE FROM reservations
                 WHERE id=?"
            );

            $stmt->execute([$id]);
        }
    }

    header('Location: admin.php');
    exit;
}


/* STATISTIQUES */
$total = $pdo
    ->query("SELECT COUNT(*) FROM reservations")
    ->fetchColumn();

$pending = $pdo
    ->query("SELECT COUNT(*) FROM reservations WHERE status='pending'")
    ->fetchColumn();

$confirmed = $pdo
    ->query("SELECT COUNT(*) FROM reservations WHERE status='confirmed'")
    ->fetchColumn();

$cancelled = $pdo
    ->query("SELECT COUNT(*) FROM reservations WHERE status='cancelled'")
    ->fetchColumn();

$messages = $pdo
    ->query("SELECT COUNT(*) FROM messages")
    ->fetchColumn();


/* RÉSERVATIONS */
$stmt = $pdo->query(
    "SELECT *
     FROM reservations
     ORDER BY created_at DESC"
);

$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="fr">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width,initial-scale=1">

<title>Bella — Dashboard</title>

<style>

*{
    box-sizing:border-box;
}

body{
    margin:0;
    background:#f4eee5;
    color:#2a211c;
    font-family:Arial,sans-serif;
}

header{
    background:#3d2418;
    color:white;
    padding:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{
    font-size:30px;
    font-weight:bold;
}

.logo span{
    color:#b86d45;
}

.logout{
    color:white;
    text-decoration:none;
    background:#754025;
    padding:10px 15px;
    border-radius:7px;
}

.container{
    width:94%;
    max-width:1400px;
    margin:30px auto;
}

.subtitle{
    color:#777;
}

.stats{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:18px;
    margin:30px 0;
}

.card{
    background:white;
    padding:25px;
    border-radius:14px;
    box-shadow:0 5px 20px rgba(0,0,0,.07);
}

.number{
    font-size:34px;
    font-weight:bold;
    margin-top:10px;
}

.card.pending{
    border-left:5px solid #e6a23c;
}

.card.confirmed{
    border-left:5px solid #3b9b62;
}

.card.cancelled{
    border-left:5px solid #c94c4c;
}

.panel{
    background:white;
    padding:25px;
    border-radius:14px;
    box-shadow:0 5px 20px rgba(0,0,0,.07);
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
    min-width:1050px;
}

th,td{
    padding:14px 10px;
    border-bottom:1px solid #eee;
    text-align:left;
    vertical-align:top;
}

th{
    background:#f5eee5;
}

.status{
    display:inline-block;
    padding:6px 10px;
    border-radius:20px;
    font-size:13px;
    font-weight:bold;
}

.status.pending{
    background:#fff0cf;
    color:#9b6500;
}

.status.confirmed{
    background:#dff5e7;
    color:#237342;
}

.status.cancelled{
    background:#ffe0e0;
    color:#a32929;
}

.actions{
    display:flex;
    gap:7px;
    flex-wrap:wrap;
}

.actions form{
    margin:0;
}

.actions button{
    width:auto;
    padding:8px 10px;
    border:0;
    border-radius:6px;
    color:white;
    cursor:pointer;
}

.btn-confirm{
    background:#328553;
}

.btn-cancel{
    background:#a86b20;
}

.btn-delete{
    background:#a52f2f;
}

.empty{
    text-align:center;
    padding:50px;
    color:#888;
}

@media(max-width:700px){

    header{
        padding:15px;
    }

    .container{
        width:96%;
    }

    .panel{
        padding:15px;
    }
}

</style>

</head>

<body>

<header>

    <div class="logo">
        BELLA<span>.</span>
    </div>

    <a href="admin.php?logout=1" class="logout">
        Déconnexion
    </a>

</header>


<div class="container">

    <h1>Tableau de bord</h1>

    <p class="subtitle">
        Gestion du restaurant Bella — Kinshasa
    </p>


    <div class="stats">

        <div class="card">
            <div>Total réservations</div>
            <div class="number">
                <?= $total ?>
            </div>
        </div>

        <div class="card pending">
            <div>En attente</div>
            <div class="number">
                <?= $pending ?>
            </div>
        </div>

        <div class="card confirmed">
            <div>Confirmées</div>
            <div class="number">
                <?= $confirmed ?>
            </div>
        </div>

        <div class="card cancelled">
            <div>Annulées</div>
            <div class="number">
                <?= $cancelled ?>
            </div>
        </div>

        <div class="card">
            <div>Messages</div>
            <div class="number">
                <?= $messages ?>
            </div>
        </div>

    </div>


    <div class="panel">

        <h2>Réservations</h2>

        <?php if (empty($reservations)): ?>

            <div class="empty">
                Aucune réservation pour le moment.
            </div>

        <?php else: ?>

        <table>

            <thead>

            <tr>
                <th>ID</th>
                <th>Client</th>
                <th>Contact</th>
                <th>Date</th>
                <th>Heure</th>
                <th>Personnes</th>
                <th>Message</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>

            </thead>

            <tbody>

            <?php foreach ($reservations as $r): ?>

            <?php
                $status = $r['status'] ?? 'pending';

                if ($status === 'confirmed') {
                    $status_label = 'Confirmée';
                }
                elseif ($status === 'cancelled') {
                    $status_label = 'Annulée';
                }
                else {
                    $status_label = 'En attente';
                }
            ?>

            <tr>

                <td>
                    #<?= (int)$r['id'] ?>
                </td>

                <td>
                    <strong>
                        <?= htmlspecialchars($r['customer_name']) ?>
                    </strong>
                </td>

                <td>
                    <?= htmlspecialchars($r['email']) ?><br>
                    <?= htmlspecialchars($r['phone']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($r['reservation_date']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($r['reservation_time']) ?>
                </td>

                <td>
                    <?= (int)$r['guests'] ?>
                </td>

                <td>
                    <?= htmlspecialchars($r['message'] ?? '') ?>
                </td>

                <td>

                    <span class="status <?= htmlspecialchars($status) ?>">
                        <?= $status_label ?>
                    </span>

                </td>

                <td>

                    <div class="actions">

                        <?php if ($status !== 'confirmed'): ?>

                        <form method="POST">

                            <input
                                type="hidden"
                                name="id"
                                value="<?= (int)$r['id'] ?>"
                            >

                            <button
                                type="submit"
                                name="confirm"
                                class="btn-confirm"
                            >
                                Confirmer
                            </button>

                        </form>

                        <?php endif; ?>


                        <?php if ($status !== 'cancelled'): ?>

                        <form method="POST">

                            <input
                                type="hidden"
                                name="id"
                                value="<?= (int)$r['id'] ?>"
                            >

                            <button
                                type="submit"
                                name="cancel"
                                class="btn-cancel"
                            >
                                Annuler
                            </button>

                        </form>

                        <?php endif; ?>


                        <form
                            method="POST"
                            onsubmit="return confirm('Supprimer cette réservation ?');"
                        >

                            <input
                                type="hidden"
                                name="id"
                                value="<?= (int)$r['id'] ?>"
                            >

                            <button
                                type="submit"
                                name="delete"
                                class="btn-delete"
                            >
                                Supprimer
                            </button>

                        </form>

                    </div>

                </td>

            </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
