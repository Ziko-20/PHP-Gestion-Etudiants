# PHP - Gestion des Étudiants

## Description

Programme de gestion des étudiants développé en PHP à partir d'un tableau associatif. Il permet d'afficher les informations des étudiants, de vérifier leur admission, de calculer la moyenne générale, de compter les étudiants admis et non admis et d'identifier le meilleur étudiant.

## Fonctionnalités

- Affichage du nom et de la note de chaque étudiant.
- Vérification du statut de chaque étudiant :
  - **Admis** : note supérieure ou égale à 10.
  - **Non admis** : note inférieure à 10.
- Calcul de la moyenne générale des étudiants.
- Comptage du nombre d'étudiants admis.
- Comptage du nombre d'étudiants non admis.
- Recherche du meilleur étudiant selon sa note.
- Affichage du nom et de la note du meilleur étudiant.

## Technologies utilisées

- **PHP** : traitement des données et logique du programme.

## Concepts PHP utilisés

| Concept | Utilisation |
|---|---|
| Tableaux associatifs | Stockage des noms et des notes |
| `foreach` | Parcours des étudiants |
| `function` | Création de fonctions personnalisées |
| `return` | Retour des résultats des fonctions |
| `if / else` | Vérification de l'admission et recherche du meilleur étudiant |
| `count()` | Détermination du nombre d'étudiants |

## Données utilisées

```php
$etudiants = [
    ["nom" => "Zakaria", "note" => 15],
    ["nom" => "Ahmed", "note" => 8],
    ["nom" => "Youssef", "note" => 12],
    ["nom" => "Amine", "note" => 9],
    ["nom" => "Hamza", "note" => 17]
];
```

## Fonctions principales

### 1. estAdmis($note)

Vérifie si un étudiant est admis ou non selon sa note.

### 2. calculerMoyenne($etudiants)

Calcule la somme des notes, puis retourne la moyenne générale des étudiants.

## Exemple de résultats

| Étudiant | Note | Résultat |
|---|---:|---|
| Zakaria | 15 | Admis |
| Ahmed | 8 | Non admis |
| Youssef | 12 | Admis |
| Amine | 9 | Non admis |
| Hamza | 17 | Admis |

### Statistiques

- Nombre d'étudiants : **5**
- Moyenne générale : **12.2**
- Étudiants admis : **3**
- Étudiants non admis : **2**
- Meilleur étudiant : **Hamza**
- Meilleure note : **17/20**



## Auteur

**Zakaria Lemchaouri**

GitHub : [@Ziko-20](https://github.com/Ziko-20)
