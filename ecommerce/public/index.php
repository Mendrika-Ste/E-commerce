<?php
session_start();

require __DIR__ . '/../vendor/autoload.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
});

// Chargement des modèles
foreach (['helpers', 'categorie', 'produit'] as $model) {
    require __DIR__ . '/../app/models/' . $model . '.php';
}

// Page d'accueil
Flight::route('/', function () {
    Flight::render('home', ['titre' => 'Accueil']);
});

// Liste des produits
Flight::route('GET /admin/produits', function () {
    admin_page('produits', [
        'produits' => tous_les_produits()
    ], 'Gestion des produits');
});

// Formulaire d'ajout
Flight::route('GET /admin/produits/ajout', function () {
    admin_page('form_produit', [
        'titreForm' => 'Ajouter un produit',
        'action' => '/admin/produits/ajout',
        'valeurs' => ['note' => 5],
        'categories' => liste_categories(),
        'erreurs' => [],
        'photosExistantes' => [],
        'edition' => false
    ], 'Ajouter un produit');
});

// Enregistrement du produit
Flight::route('POST /admin/produits/ajout', function () {
    $d = Flight::request()->data;

    $val = [
        'nom' => trim((string)$d->nom),
        'prix' => (string)$d->prix,
        'description' => (string)$d->description,
        'note' => (int)$d->note,
        'categorie_id' => (int)$d->categorie_id
    ];

    [$photos, $uploadErrors] = save_uploaded_photos($_FILES['photos'] ?? []);
    $errors = $uploadErrors;

    if ($val['nom'] === '') {
        $errors[] = 'Le nom est obligatoire.';
    }

    if (!is_numeric($val['prix']) || (float)$val['prix'] <= 0) {
        $errors[] = 'Le prix doit être supérieur à 0.';
    }

    if (count($photos) < 2) {
        $errors[] = 'Deux photos minimum sont obligatoires.';
    }

    if (!categorie_par_id($val['categorie_id'])) {
        $errors[] = 'Veuillez choisir une catégorie valide.';
    }

    if ($errors) {
        foreach ($photos as $f) {
            delete_photo_file($f);
        }

        admin_page('form_produit', [
            'titreForm' => 'Ajouter un produit',
            'action' => '/admin/produits/ajout',
            'valeurs' => $val,
            'categories' => liste_categories(),
            'erreurs' => $errors,
            'photosExistantes' => [],
            'edition' => false
        ], 'Ajouter un produit');

        return;
    }

    ajouter_produit($val, $photos);

    $_SESSION['flash_success'] = 'Produit ajouté.';
    Flight::redirect('/admin/produits');
});

Flight::route('GET /admin/produits/@id:[0-9]+/modifier', function($id) {
    $p = fiche_produit((int)$id);

    if (!$p) {
        Flight::notFound();
        return;
    }

    admin_page('form_produit', [
        'titreForm' => 'Modifier le produit',
        'action' => '/admin/produits/'.$id.'/modifier',
        'valeurs' => $p,
        'categories' => liste_categories(),
        'erreurs' => [],
        'photosExistantes' => array_column($p['photos'], 'fichier'),
        'edition' => true
    ], 'Modifier un produit');
});

Flight::route('POST /admin/produits/@id:[0-9]+/modifier', function($id) {
    $p = fiche_produit((int)$id);

    if (!$p) {
        Flight::notFound();
        return;
    }

    $d = Flight::request()->data;

    $val = [
        'nom' => trim((string)$d->nom),
        'prix' => (string)$d->prix,
        'description' => (string)$d->description,
        'note' => (int)$d->note,
        'categorie_id' => (int)$d->categorie_id
    ];

    [$photos, $uploadErrors] = save_uploaded_photos($_FILES['photos'] ?? []);
    $errors = $uploadErrors;

    if ($val['nom'] === '') {
        $errors[] = 'Le nom est obligatoire.';
    }

    if (!is_numeric($val['prix']) || (float)$val['prix'] <= 0) {
        $errors[] = 'Le prix doit être supérieur à 0.';
    }

    if (count($p['photos']) + count($photos) < 2) {
        $errors[] = 'Deux photos minimum sont obligatoires.';
    }

    if (!categorie_par_id($val['categorie_id'])) {
        $errors[] = 'Veuillez choisir une catégorie valide.';
    }

    if ($errors) {
        foreach ($photos as $f) {
            delete_photo_file($f);
        }

        admin_page('form_produit', [
            'titreForm' => 'Modifier le produit',
            'action' => '/admin/produits/'.$id.'/modifier',
            'valeurs' => $val,
            'categories' => liste_categories(),
            'erreurs' => $errors,
            'photosExistantes' => array_column($p['photos'], 'fichier'),
            'edition' => true
        ], 'Modifier un produit');

        return;
    }

    modifier_produit((int)$id, $val, $photos);

    $_SESSION['flash_success'] = 'Produit modifié.';
    Flight::redirect('/admin/produits');
});

Flight::route('POST /admin/produits/@id:[0-9]+/supprimer', function($id) {
    supprimer_produit((int)$id);

    $_SESSION['flash_success'] = 'Produit supprimé.';

    Flight::redirect('/admin/produits');
});
Flight::start();