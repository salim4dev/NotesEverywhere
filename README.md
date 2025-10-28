# NotesEverywhere – Application de prise de notes avec API et MySQL

![NotesEverywhere](Capture2.PNG)

## 📌 Présentation

**NotesEverywhere** est une application web open source permettant de **prendre, modifier et supprimer des notes** via une **API PHP** reliée à une base **MySQL**.  

L’application est conçue pour être **sécurisée et indépendante** : toutes les données sont **stockées uniquement sur votre serveur**, et **aucune information n’est envoyée vers des services tiers**.  

Le nom “**Everywhere**” reflète la philosophie du projet : une fois hébergée, l’application est accessible **depuis n’importe où**, tout en restant sous votre contrôle total.  

---

## ⚡ Fonctionnalités

- Ajouter des notes avec **titre** et **contenu** via l’API  
- Modifier et supprimer des notes existantes via l’API  
- Affichage dynamique des notes depuis la base de données  
- Fonctionne depuis **n’importe quel navigateur** connecté à votre serveur  
- Données entièrement **sous votre contrôle**, aucune dépendance à des services externes  

---

## 🔒 Sécurité et indépendance

- Vos notes restent **exclusivement sur votre serveur**.  
- Les entrées sont traitées via PHP avec **échapement HTML** pour éviter les injections.  
- Pas d’API externe, pas de collecte de données : **vous êtes le seul à gérer vos notes**.  

> Contrairement à d’autres applications de notes, NotesEverywhere garantit **la confidentialité et la maîtrise totale des données**.

---

## 🛠️ Installation et hébergement

Pour profiter de NotesEverywhere **depuis n’importe où**, vous devez héberger l’application sur un serveur PHP + MySQL accessible via Internet.  

### 1️⃣ Créer la base de données MySQL

Exemple de table pour stocker les notes :

```sql
CREATE TABLE notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    contenu TEXT NOT NULL,
    location VARCHAR(255),
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### 2️⃣ Configurer la connexion à la base

Dans config/db.php, renseignez vos identifiants :
```php
<?php
$host = "votre_host.com...";  // Ton hostname 
$dbname = "votre_base";  // Ton nom de base
$username = "votre_user";  // Ton username
$password = "votre_mdp";  // Ton mot de passe

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion: " . $e->getMessage());
}
?>
```
### 3️⃣ Hébergement

Déposez l’intégralité du projet (index.html, app.js, style.css, dossier api/) sur votre serveur web (InfinityFree, Hostinger ou VPS).

Accédez ensuite à l’application depuis n’importe où via votre domaine ou sous-domaine :

https://votre-domaine.com/index.html


** NotesEverywhere fonctionne pleinement en ligne, peu importe l’emplacement de l’utilisateur.

## 4️⃣ Utilisation locale (optionnelle)

Si vous souhaitez tester en local :

- Installez XAMPP, WAMP ou Laragon.

- Placez le projet dans le dossier htdocs (ou équivalent).

- Lancez Apache et MySQL.

- Accédez à :

http://localhost/noteseverywhere/index.html


Pratique pour développement ou tests, mais pour l’accès “everywhere”, l’hébergement en ligne est recommandé.

---

## 🔗 Fonctionnement technique

- Frontend : HTML/CSS/JS

- Backend API : PHP avec fichiers add_note.php, get_notes.php, delete_note.php, update_note.php

- Base de données : MySQL

- Communication : fetch() depuis JavaScript vers les endpoints PHP

Chaque action (ajout, modification, suppression) passe par l’API backend reliée à une base de données.

---

## ⚡ Points clés

- Sécurisée et indépendante : vos données restent sur votre serveur

- Accessible partout : hébergement en ligne pour NotesEverywhere

- Compatible avec toute installation PHP + MySQL

- Simple et intuitive : interface claire pour ajouter, modifier et supprimer des notes

---
## 🔐 Améliorations à venir

Le projet est en constante évolution. Les prochaines étapes incluent :

🔑 Authentification utilisateur (login avant utilisation)

🔒 Chiffrement des données côté client et/ou serveur

🧱 Gestion multi-utilisateurs avec rôles et permissions

📡 Sauvegarde automatique chiffrée

📱 Interface responsive améliorée

💬 Support des notes partagées entre comptes

- Ces futures améliorations visent à faire de NotesEverywhere un outil complet, sécurisé et adapté à un usage professionnel.


