# CRUD

Créé par Clara Marchal

- Réaliser un site à l’aide de PHP permettant de réaliser un CRUD (Create, Read, Update, 
Delete) sur le thème de votre choix. -> V

- Seul les administrateurs doivent pouvoir effectuer les actions Create, Update et Delete. 
Pensez à vérifier leur rôle. 

## Injections SQL :
utilisateurs SQL avec droits limités
requetes preparées avec pdo->prepare / execute -> V

## Attaques XSS :
verification formulare coté serveur
utilisation de htmlSpecialChars pour securisé les données en PHP -> V

## Attaques CSRF : 
tokens CSRF (correspondance site/session et POST) pour eviter les manipulations par outils externes


## Bonne Pratique :
hashage du mot de passe (algorytme ByCript) -> V

# Securités non mise en place :

## attaques DDoS : 
Hebergeur avec par-feu
attribut SameSite