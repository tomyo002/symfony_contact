# Symfony 6.3

## auteur  
- Daret Tom (dare0005)

## Installation / Configuration

configuration de composer
``` bash
composer install
```
configuration de la base de donnée
> contact :  
> composé de 4 attributs
> > - id
> > > clé primaire, int
> > - firstname
> > > varchar(100)
> > - lastname
> > > varchar(100)
> > - email
> > > varchar(100)

## Serveur Web local

### Lancer le serveur web
Lancez le serveur Web local avec cette commande :
```bash
composer start
```
### Accès au serveur Web
Naviguez alors à partir de cette adresse : <http://localhost:8000>

## les tests
lancer tout les tests développé si dessous :
```shell
composer test
```

### Style de codage

Le code suit la recommandation [Symfony](https://symfony.com/doc/current/contributing/code/standards.html) :
- il peut être contrôlé avec 
```shell
composer test:cs
```
- il peut être reformaté automatiquement avec :
```shell 
composer fix:cs
```

### les tests codeception
lance la construction de codeception avec :
```shell
composer build:codeception
```

Lance les tests codeception qui génère une nouvelle base avec :
```shell
composer test:codeception
```

## génération de la base de donnée
détruit l'ancienne et génère une nouvelle :
```shell
composer db
```