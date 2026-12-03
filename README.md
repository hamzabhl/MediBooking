# 🩺 MediBooking

**MediBooking** est une plateforme web de prise de rendez-vous médicaux développée en **PHP** et **MySQL**. Elle simplifie la relation entre **patients**, **médecins** et **administrateurs** grâce à des tableaux de bord dédiés, une recherche de praticiens en temps réel, la réservation de créneaux disponibles et la validation des comptes médecins.

---

## ✨ Fonctionnalités

### Public et Recherche
- **Recherche en temps réel avec autocomplétion :** Trouvez un médecin par nom, spécialité médicale ou ville avec suggestions instantanées.
- **Filtres rapides :** Parcourez les villes disponibles et les spécialités médicales directement depuis la page d'accueil.
- **Disponibilités en temps réel :** Consultez les jours et créneaux disponibles dans une fenêtre interactive avant de réserver.

### Espace Patient
- **Prise de rendez-vous :** Réservez un créneau de consultation disponible avec confirmation immédiate.
- **Gestion des rendez-vous :** Consultez, recherchez et annulez vos rendez-vous via un tableau filtrable (DataTables).
- **Indicateurs d'activité :** Suivez le nombre de rendez-vous totaux, confirmés et annulés par période (Jour, Semaine, Mois, Année).
- **Profil et sécurité :** Modifiez vos informations personnelles et votre mot de passe.

### Espace Médecin
- **Agenda des consultations :** Consultez les prochains rendez-vous patients et gérez le statut des réservations.
- **Statistiques du cabinet :** Analysez votre activité selon des vues journalières, hebdomadaires, mensuelles et annuelles.
- **Profil professionnel :** Gérez vos coordonnées, l'adresse du cabinet, la ville et les tarifs de consultation (en `DHS`).

### Espace Administrateur
- **Vérification des médecins :** Examinez les inscriptions en attente, consultez les certificats médicaux téléversés et approuvez ou rejetez les demandes.
- **Gestion des utilisateurs :** Visualisez et gérez les médecins confirmés ainsi que les patients inscrits.
- **Catalogue des spécialités :** Ajoutez, supprimez ou importez en masse les spécialités médicales disponibles sur la plateforme.

---

## 🛠️ Stack Technique

- **Backend :** PHP (architecture orientée objet de type MVC avec Services et Contrôleurs)
- **Base de données :** MySQL (PDO)
- **Frontend :** HTML5, CSS3, Bootstrap 5.3, Bootstrap Icons, Google Fonts (*Plus Jakarta Sans* & *Inter*)
- **Bibliothèques JavaScript :** Vanilla JS, jQuery, DataTables, SweetAlert2, Chart.js
- **Routage :** URLs propres via Apache `.htaccess`
- **Documents PDF (TCPDF) :** Génération et téléchargement de justificatifs/récapitulatifs de rendez-vous au format PDF.
- **Notifications par e-mail (PHPMailer) :** Envoi automatique d'e-mails transactionnels (confirmations, notifications de compte, validations).

---

## 📁 Structure du projet

```text
medibooking_production/
├── classes/              # Modèles métier (User, Patient, Medecin, Rdv, Specialite)
├── connexion/            # Connexion à la base de données (PDO)
├── controller/           # Contrôleurs et endpoints AJAX
├── exceptions/           # Exceptions personnalisées (validation, erreurs métier)
├── img/                  # Images statiques et icônes
├── services/             # Logique métier et requêtes SQL
├── storage/              # Stockage local (ignoré par Git)
├── uploads/              # Certificats médicaux téléversés (ignoré par Git)
├── vendor/               # Dépendances PHP (PHPMailer, TCPDF)
├── composer.json         # Configuration des dépendances Composer
├── views/
│   ├── Admin/            # Tableau de bord administrateur
│   ├── Medecin/          # Tableau de bord médecin
│   ├── Patient/          # Tableau de bord patient
│   ├── js/               # Scripts frontend partagés (script.php)
│   ├── home.php          # Page d'accueil et recherche de médecins
│   └── request-admin.php # Page d'accès démo administrateur
├── .gitignore
├── .htaccess             # Règles de réécriture d'URL
├── index.php             # Contrôleur frontal / routeur
└── racine.php            # Configuration des chemins et de l'URL de base
```

## 🌐 Démo en ligne

https://medibooking.free.nf/

## 📬 Contact

Hamza Bahloul   
Email : hamzabahloul.pro@gmail.com

## 📄 Licence

Ce projet est mis à disposition à des fins éducatives et de démonstration (portfolio).
