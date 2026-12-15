<?php
function produits_par_categorie(int $idCategorie): array {
    $s=db()->prepare('SELECT p.*, c.nom AS categorie FROM produit p JOIN categorie c ON c.id=p.categorie_id WHERE p.categorie_id=? ORDER BY p.id DESC');
    $s->execute([$idCategorie]); return $s->fetchAll();
}
function tous_les_produits(): array {
    return db()->query('SELECT p.*, c.nom AS categorie FROM produit p JOIN categorie c ON c.id=p.categorie_id ORDER BY p.id DESC')->fetchAll();
}
function fiche_produit(int $id): ?array {
    $s=db()->prepare('SELECT p.*, c.nom AS categorie FROM produit p JOIN categorie c ON c.id=p.categorie_id WHERE p.id=?'); $s->execute([$id]);
    $p=$s->fetch(); if (!$p) return null;
    $s=db()->prepare('SELECT id, fichier FROM photo_produit WHERE produit_id=? ORDER BY id'); $s->execute([$id]); $p['photos']=$s->fetchAll();
    if (!$p['photos']) $p['photos']=[['fichier'=>$p['photo']]];
    return $p;
}
function ajouter_produit(array $d, array $photos): int {
    $s=db()->prepare('INSERT INTO produit(nom,prix,description,note,photo,categorie_id) VALUES(?,?,?,?,?,?)');
    $s->execute([$d['nom'],$d['prix'],$d['description'],$d['note'],$photos[0],$d['categorie_id']]); $id=(int)db()->lastInsertId();
    $ins=db()->prepare('INSERT INTO photo_produit(produit_id,fichier) VALUES(?,?)'); foreach($photos as $f) $ins->execute([$id,$f]); return $id;
}
function modifier_produit(int $id, array $d, array $nouvellesPhotos): void {
    $p=fiche_produit($id); if (!$p) throw new RuntimeException('Produit introuvable.');
    $fichiers=array_column($p['photos'],'fichier'); $fichiers=array_values(array_unique(array_merge($fichiers,$nouvellesPhotos)));
    $s=db()->prepare('UPDATE produit SET nom=?,prix=?,description=?,note=?,photo=?,categorie_id=? WHERE id=?');
    $s->execute([$d['nom'],$d['prix'],$d['description'],$d['note'],$fichiers[0],$d['categorie_id'],$id]);
    if ($nouvellesPhotos) { $ins=db()->prepare('INSERT INTO photo_produit(produit_id,fichier) VALUES(?,?)'); foreach($nouvellesPhotos as $f) $ins->execute([$id,$f]); }
}
function supprimer_produit(int $id): void {
    $p=fiche_produit($id); if (!$p) return;
    $s=db()->prepare('DELETE FROM produit WHERE id=?'); $s->execute([$id]);
    foreach(array_unique(array_column($p['photos'],'fichier')) as $f) delete_photo_file($f);
}
