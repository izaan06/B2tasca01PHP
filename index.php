<?php
require_once 'autoload.php';
require_once 'DataGenerator.php';

session_start();

use Classes\Biblioteca;
use Classes\Usuari;
use Exceptions\EmailInvalidException;

// Crear biblioteca si no existeix
if (!isset($_SESSION['biblioteca'])) {
    $biblioteca = new Biblioteca("Biblioteca Central");
    $errors = generarDades($biblioteca); // Genera datos
    $_SESSION['biblioteca'] = serialize($biblioteca); // Guardar como string serializado
    $_SESSION['errors'] = $errors;
} else {
    $biblioteca = unserialize($_SESSION['biblioteca']); // Recuperar biblioteca
    $errors = $_SESSION['errors'] ?? [];
    $_SESSION['errors'] = [];
}

// Afegir usuari nou
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    try {
        if (!$biblioteca->cercarUsuari($nom)) {
            $usuari = new Usuari($nom, $email);
            $biblioteca->afegirUsuari($usuari);
            $_SESSION['biblioteca'] = serialize($biblioteca);
            $errors = [];
        } else {
            $errors[] = "L'usuari ja existeix: $nom";
        }
    } catch (EmailInvalidException $e) {
        $errors[] = $e->getMessage();
    }
    $_SESSION['errors'] = $errors;
    header("Location: index.php?page=usuaris");
    exit;
}

// Captura GET
$page = $_GET['page'] ?? 'inici';
$type = $_GET['type'] ?? null;
$id = $_GET['id'] ?? null;
$material_id = $_GET['material_id'] ?? null;
$usuari_id = $_GET['usuari_id'] ?? null;

// Gestionar préstecs
if ($page === 'prestec' && $material_id !== null && $usuari_id !== null) {
    $material = $biblioteca->cercarPerId((int)$material_id);
    $usuari = $biblioteca->getUsuaris()[$usuari_id] ?? null;

    if ($material && $usuari) {
        try {
            $biblioteca->prestarMaterial($material->getId(), $usuari->getNom());
        } catch (\Exceptions\MaterialJaPrestatException | \Exceptions\MaterialNoDisponibleException | \Exceptions\UsuariNoTrobatException $e) {
            $errors[] = $e->getMessage();
        }
    } else {
        if (!$material) $errors[] = "Material no trobat";
        if (!$usuari) $errors[] = "Usuari no trobat";
    }

    $_SESSION['biblioteca'] = serialize($biblioteca);
    $_SESSION['errors'] = $errors;
    header("Location: index.php?page=prestecs"); 
    exit;
}

// Gestionar retorn
if ($page === 'retorn' && $material_id !== null) {
    $material = $biblioteca->cercarPerId((int)$material_id);
    if ($material && !$material->isDisponible()) {
        $biblioteca->retornarMaterial($material->getId());
        $_SESSION['biblioteca'] = serialize($biblioteca);
    }
    header("Location: index.php?page=prestecs"); 
    exit;
}

// Gestionar reserva
if ($page === 'reserva' && $material_id !== null && $usuari_id !== null) {
    $material = $biblioteca->cercarPerId((int)$material_id);
    $usuari = $biblioteca->getUsuaris()[$usuari_id] ?? null;

    if ($material && $usuari && method_exists($material, 'reservar')) {
        try {
            $material->reservar($usuari->getNom());
        } catch (\Exceptions\MaterialJaPrestatException | \Exceptions\MaterialNoDisponibleException | \Exceptions\UsuariNoTrobatException | \Exceptions\MaterialJaReservatException $e) {
            $errors[] = $e->getMessage();
        }
        $_SESSION['biblioteca'] = serialize($biblioteca);
        $_SESSION['errors'] = $errors;
    }

    header("Location: index.php?page=reservas"); 
    exit;
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
<meta charset="UTF-8">
<title>Biblioteca</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">📚 Biblioteca</a>
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link <?= $page=='inici'?'active':'' ?>" href="index.php">🏠 Inici</a></li>
            <li class="nav-item"><a class="nav-link <?= $page=='materials'?'active':'' ?>" href="index.php?page=materials">📚 Materials</a></li>
            <li class="nav-item"><a class="nav-link <?= $page=='usuaris'?'active':'' ?>" href="index.php?page=usuaris">👥 Usuaris</a></li>
            <li class="nav-item"><a class="nav-link <?= $page=='prestecs'?'active':'' ?>" href="index.php?page=prestecs">🔄 Préstecs</a></li>
            <li class="nav-item"><a class="nav-link <?= $page=='estadistiques'?'active':'' ?>" href="index.php?page=estadistiques">📊 Estadístiques</a></li>
        </ul>
    </div>
</nav>
<div class="container">

<!-- Mostrar errors -->
<?php
if (!empty($errors)) {
    foreach ($errors as $error): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow mt-3" role="alert">
            <h4 class="alert-heading">⚠️ Error</h4>
            <p><?= htmlspecialchars($error) ?></p>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endforeach;
    $errors = [];
    $_SESSION['errors'] = [];
}
?>

<?php
switch($page):

case 'inici':
    echo "<h2>Dashboard</h2><br>";
    $stats = $biblioteca->obternirEstadistiques();
    echo '<div class="row row-cols-1 row-cols-md-3 g-3">';
    foreach ($stats['per_tipus'] as $tipus => $num) {
        echo "<div class='col'><div class='card text-white bg-success h-100 text-center'><div class='card-body'><h5>{$tipus}</h5><p class='display-6'>{$num}</p></div></div></div>";
    }
    echo "</div>";
    break;

case 'materials':
    echo "<h2>Materials disponibles</h2><br>";
    $materials = $biblioteca->llistarDisponibles();
    if ($type) $materials = $biblioteca->llistarPerTipus($type);
    usort($materials, fn($a, $b) => $a->getId() <=> $b->getId());
    $usuaris = $biblioteca->getUsuaris();

    if (!empty($materials)) {
        echo '<table class="table table-striped table-hover"><thead class="table-dark">
            <tr><th>ID</th><th>Títol</th><th>Autor</th><th>Tipus</th><th>Accions</th></tr></thead><tbody>';

        foreach ($materials as $m) {
            echo "<tr>
                <td>{$m->getId()}</td>
                <td>{$m->getTitol()}</td>
                <td>{$m->getAutor()}</td>
                <td>{$m->getTipus()}</td>
                <td>";
            
            echo "<a href='index.php?page=material&id={$m->getId()}' class='btn btn-sm btn-primary mb-1'>Detall</a> ";

            if ($m->isDisponible() && !empty($usuaris)) {
                echo "<form method='get' class='d-inline'>";
                echo "<input type='hidden' name='page' value='prestec'>";
                echo "<input type='hidden' name='material_id' value='{$m->getId()}'>";
                echo "<select name='usuari_id' class='form-select form-select-sm d-inline w-auto me-1'>";
                foreach ($usuaris as $idx => $u) {
                    echo "<option value='{$idx}'>" . htmlspecialchars($u->getNom()) . "</option>";
                }
                echo "</select>";
                echo "<button type='submit' class='btn btn-sm btn-success'>Prestar</button>";
                echo "</form>";
            } elseif (!$m->isDisponible()) {
                echo "<span class='badge bg-danger'>Prestada</span>";
            }

            echo "</td></tr>";
        }

        echo '</tbody></table>';
    } else echo "<p class='text-muted'>No hi ha materials.</p>";
    break;

case 'material':
    if ($id !== null) {
        $m = $biblioteca->cercarPerId((int)$id);
        if ($m) {
            echo "<h2>Detall del material: {$m->getTitol()}</h2><br>";
            echo "<ul class='list-group'>";
            echo "<li class='list-group-item'>ID: {$m->getId()}</li>";
            echo "<li class='list-group-item'>Títol: {$m->getTitol()}</li>";
            echo "<li class='list-group-item'>Autor: {$m->getAutor()}</li>";
            echo "<li class='list-group-item'>Tipus: {$m->getTipus()}</li>";
            if (method_exists($m, 'getAny')) echo "<li class='list-group-item'>Any: {$m->getAny()}</li>";
            if (method_exists($m, 'getPàgines')) echo "<li class='list-group-item'>Pàgines: {$m->getPàgines()}</li>";
            if (method_exists($m, 'getDurada')) echo "<li class='list-group-item'>Durada: {$m->getDurada()} min</li>";
            if (method_exists($m, 'getNumero')) echo "<li class='list-group-item'>Número: {$m->getNumero()}</li>";
            echo "<li class='list-group-item'>Disponibilitat: " . ($m->isDisponible() ? "Disponible" : "Prestada") . "</li>";
            if (!$m->isDisponible()) echo "<li class='list-group-item'>Usuari que la té: {$m->getUsuariPrestat()}</li>";
            echo "</ul>";
        } else echo "<p class='text-muted'>Material no trobat.</p>";
    }
    break;

case 'usuaris':
    echo "<h2>Usuaris</h2>";
    echo '<form method="post" class="row g-3 mb-4"><input type="hidden" name="add_user" value="1">
        <div class="col-md-4"><input type="text" name="nom" class="form-control" placeholder="Nom usuari" required></div>
        <div class="col-md-4"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
        <div class="col-md-4"><button class="btn btn-success" type="submit">Afegir nou usuari</button></div>
    </form>';
    $usuaris = $biblioteca->getUsuaris();
    if (!empty($usuaris)) {
        echo '<table class="table table-striped table-hover"><thead class="table-dark"><tr><th>ID</th><th>Nom</th><th>Email</th><th>Accions</th></tr></thead><tbody>';
        foreach ($usuaris as $idx => $u) {
            echo "<tr>
                <td>{$idx}</td>
                <td>{$u->getNom()}</td>
                <td>{$u->getEmail()}</td>
                <td><a href='index.php?page=usuari&id={$idx}' class='btn btn-sm btn-primary'>Perfil</a></td>
            </tr>";
        }
        echo '</tbody></table>';
    }
    break;

case 'prestecs':
    echo "<h2>Préstecs actius</h2><br>";
    $prestats = array_filter($biblioteca->llistarPrestat(), fn($m) => $m->getUsuariPrestat() !== null);
    if (!empty($prestats)) {
        echo '<table class="table table-striped table-hover"><thead class="table-dark"><tr><th>ID</th><th>Títol</th><th>Tipus</th><th>Usuari</th><th>Accions</th></tr></thead><tbody>';
        foreach ($prestats as $m) {
            $usuari = $m->getUsuariPrestat() ?? 'Desconegut';
            echo "<tr>
                <td>{$m->getId()}</td>
                <td>{$m->getTitol()}</td>
                <td>{$m->getTipus()}</td>
                <td>{$usuari}</td>
                <td><a href='index.php?page=retorn&material_id={$m->getId()}' class='btn btn-sm btn-success'>Retornar</a></td>
            </tr>";
        }
        echo '</tbody></table>';
    } else echo "<p class='text-muted'>No hi ha préstecs actius.</p>";
    break;

case 'usuari':
    if ($id !== null) {
        $u = $biblioteca->getUsuaris()[$id] ?? null;
        if ($u) {
            echo "<h2>Perfil usuari: {$u->getNom()}</h2><br>";
            echo "<ul class='list-group'>";
            echo "<li class='list-group-item'>Email: {$u->getEmail()}</li>";
            echo "<li class='list-group-item'>Préstecs actius: " . count($u->getMaterialsPrestat()) . "</li>";
            echo "</ul>";
        }
    }
    break;

case 'estadistiques':
    echo "<h2>Estadístiques</h2><br>";
    $stats = $biblioteca->obternirEstadistiques();

    echo '<div class="row row-cols-1 row-cols-md-3 g-3 mb-4">';
    echo "<div class='col'><div class='card text-white bg-primary h-100 text-center'><div class='card-body'><h5 class='card-title'>Total materials</h5><p class='display-6'>{$stats['total']}</p></div></div></div>";
    echo "<div class='col'><div class='card text-white bg-success h-100 text-center'><div class='card-body'><h5 class='card-title'>Disponibles</h5><p class='display-6'>{$stats['disponibles']}</p></div></div></div>";
    echo "<div class='col'><div class='card text-white bg-danger h-100 text-center'><div class='card-body'><h5 class='card-title'>Prestats</h5><p class='display-6'>{$stats['prestats']}</p></div></div></div>";
    echo '</div>';

    echo '<h4>Materials per tipus</h4><br>';
    echo '<div class="row row-cols-1 row-cols-md-3 g-3">';
    foreach ($stats['per_tipus'] as $tipus => $num) {
        echo "<div class='col'><div class='card h-100 text-center border-secondary'>";
        echo "<div class='card-body'>";
        echo "<h5 class='card-title'>{$tipus}</h5>";
        echo "<p class='display-6'>{$num}</p>";
        echo "</div></div></div>";
    }
    echo '</div>';
    break;

endswitch;
?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
