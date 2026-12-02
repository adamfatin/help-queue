Q1:
Ils sont dans le .gitignore.
.env contient des informations secretes, donc on ne le publie pas.
vendor/ contient les bibliotheques de Composer : il est tres lourd 
Q2:
Erreur 404 (Not Found) : la route /helo n'existe pas.
Q3:
{name} accepte un seul mot (sans  / ). /hello/a/b contient deux parties,
donc aucune route ne correspond : erreur 404.
Q4:
On voit le texte " Hello <marquee>Bob! " ecrit tel quel : la balise n'est pas executee.
{{ }} protege la page : il affiche le HTML comme du texte (protection contre les attaques XSS).