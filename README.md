# Symfony 6.3

## auteur  
- Daret Tom (dare0005)

## Installation / Configuration

configuration de composer
``` bash
composer install
```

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
- il peut être reformaté automatiquement avec 
```shell 
composer fix:cs
```

### les tests codeception
Lance les tests codeception avec :
```shell
composer test:codeception
```