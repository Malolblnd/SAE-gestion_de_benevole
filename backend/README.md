<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

[Frontend repository](https://iutbg-gitlab.iutbourg.univ-lyon1.fr/sae-but2/2025-26/gestion-benevoles-association/Frontend)

# Gestion des bénévoles d'une association

## Installation

- [Installer Laravel](https://laravel.com/docs/12.x#installing-php)
- Configurer le projet
  - Renommer le fichier `.env.example` en `.env`
  - Remplir le `APP_KEY` dans `.env` 
  - Remplir les paramètres de connexion à la base de données
  
Exemple configuration base de donnée (.env)

    DB_CONNECTION=mariadb
    DB_HOST=127.0.0.1 
    DB_PORT=3306
    DB_DATABASE=sae
    DB_USERNAME=root
    DB_PASSWORD=root



## Installation avec Docker

- Installer Docker
- Lancer les commandes depuis la racine du projet:
```
docker compose down -v
docker compose up --build -d
docker exec app-php php artisan key:generate
docker exec app-php php artisan migrate
```

docker compose stop
docker compose start
