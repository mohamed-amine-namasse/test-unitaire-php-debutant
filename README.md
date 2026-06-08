## initialiser un projet Composer

on execute la commande composer init qui nous génére le dossier src,vendor et le fichier composer.json
![alt text](image-1.png)

## installation de PHPUnit

on execute la commande composer require --dev phpunit/phpunit ^9
![alt text](image-2.png)
![alt text](image-3.png)

## creation de la fonction Math.php

![alt text](image-4.png)

## On crée le fichier de test Mathtest.php et on lance le test

![alt text](image-5.png)
![alt text](image-6.png)

On obtient bien que le test a réussi

## On modifie la fonction pour faire échouer le test

![alt text](image-7.png)
![alt text](image-8.png)

## On recorrige l'erreur et on voit que le test passe

![alt text](image-9.png)
