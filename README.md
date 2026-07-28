# FoodExpress 🍔🍕🍛

Application de livraison de repas developpee en PHP natif (PDO) + MySQL,
concue pour l'examen pratique L3 RI ISI (Optimisation d'une architecture web
et automatisation FinOps sur AWS).

## Stack technique

- PHP 8 (sans framework), PDO + requetes preparees
- MySQL 8 (Amazon RDS en production)
- HTML5 / CSS3 (design system maison, inspire Uber Eats / Glovo)
- JavaScript vanilla (panier interactif, validation de formulaire)
- Apache (EC2)

## Structure du projet

```
FoodExpress/
├── assets/
│   ├── css/style.css
│   ├── js/script.js
│   └── images/            (visuels SVG des restaurants et plats)
├── config/
│   └── config.php         (connexion PDO, lit les identifiants via variables d'env)
├── database/
│   └── foodexpress.sql    (schema + donnees d'exemple)
├── includes/
│   ├── header.php
│   ├── navbar.php
│   └── footer.php
├── pages/
│   ├── index.php           Accueil
│   ├── restaurants.php     Liste des restaurants
│   ├── menu.php            Menu d'un restaurant (?id=)
│   ├── panier.php          Panier (ajout / modification / suppression)
│   └── commande.php        Formulaire de validation + enregistrement MySQL
├── .github/workflows/deploy.yml   CI/CD vers EC2
├── .env.example
└── index.php               Redirection vers /pages/index.php
```

## Base de donnees

Le schema comprend 3 tables : `restaurants`, `menus` (liee par `restaurant_id`)
et `commandes` (details de commande stockes en JSON dans `details_commande`).

Import :

```bash
mysql -h <endpoint-rds> -u <utilisateur> -p < database/foodexpress.sql
```

## Configuration (variables d'environnement)

Aucun identifiant n'est ecrit en dur dans le code. `config/config.php` lit :

| Variable | Description |
|---|---|
| `DB_HOST` | Endpoint de l'instance RDS |
| `DB_NAME` | `foodexpress` |
| `DB_USER` | Utilisateur MySQL |
| `DB_PASS` | Mot de passe |
| `DB_PORT` | `3306` par defaut |

Sur EC2 (Amazon Linux), definir ces variables pour Apache, par exemple en ajoutant
dans `/etc/httpd/conf.d/foodexpress.conf` :

```apache
<VirtualHost *:80>
    DocumentRoot /var/www/html/FoodExpress
    SetEnv DB_HOST "votre-endpoint.rds.amazonaws.com"
    SetEnv DB_NAME "foodexpress"
    SetEnv DB_USER "admin"
    SetEnv DB_PASS "votre-mot-de-passe"
    SetEnv DB_PORT "3306"
</VirtualHost>
```

Puis : `sudo systemctl restart httpd`

## Deploiement manuel sur EC2 (Amazon Linux)

```bash
sudo yum update -y
sudo yum install -y httpd php php-mysqlnd
sudo systemctl enable --now httpd

cd /var/www/html
sudo git clone <url-du-repo-prive> FoodExpress
sudo chown -R apache:apache FoodExpress
```

Ouvrir le port 80 dans le Security Group EC2 (depuis Internet) et le port 3306
dans le Security Group RDS (depuis le Security Group de l'EC2 uniquement).

## CI/CD (GitHub Actions → EC2)

Le workflow `.github/workflows/deploy.yml` deploie automatiquement a chaque
`push` sur `main` : il copie les fichiers vers l'instance EC2 via SSH puis
recharge Apache.

Secrets a configurer dans le repo GitHub (Settings → Secrets and variables → Actions) :

- `EC2_HOST` : IP publique ou DNS de l'instance
- `EC2_USER` : `ec2-user` (Amazon Linux) ou `ubuntu`
- `EC2_SSH_KEY` : cle privee `.pem` de l'instance

Les identifiants RDS restent sur l'instance EC2 (variables d'environnement Apache)
et ne transitent jamais par le workflow ni par le depot Git.

## Notes examen

- Le bloc **Tableau de bord Cloud** sur la page d'accueil est purement informatif/visuel.
- Le projet respecte le Free Tier AWS : 1 EC2 t2.micro + 1 RDS db.t3.micro Single-AZ,
  dans le meme subnet public (SG EC2 : HTTP 80 depuis Internet ; SG RDS : MySQL 3306
  depuis le SG EC2 uniquement).
