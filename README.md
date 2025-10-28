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

