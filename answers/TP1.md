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
Q5:
La table a 7 colonnes : id, name, topic, description, status, created_at, updated_at.
Je n'ai pas ecrit created_at et updated_at : elles sont creees par la ligne $table->timestamps();
Q6:
Illuminate\Database\Eloquent\MassAssignmentException  Add [name] to fillable property to allow mass assignment on [App\Models\Ticket].
Q7:
Mon ticket porte le numéro 4, parce que les tickets sont triés par date de création
(created_at), du plus ancien au plus récent. Le mien est le plus récent, donc il est en dernier.
Questions de fin de TP

1. La requête /tickets passe par :
   routes/web.php → TicketController (méthode index) → modèle Ticket
   → base de données SQLite → vue tickets/index.blade.php (avec le layout layouts/app.blade.php)
   → la page est affichée dans le navigateur.

2. Une migration sert à créer ou modifier une table avec du code.
   C'est mieux qu'une table créée à la main car elle est enregistrée dans Git,
   et tout le monde peut recréer la même table avec `php artisan migrate`.

3. Ticket::create(...) échouait car Laravel bloque par sécurité le remplissage
   automatique des champs. Il faut lister les champs autorisés dans $fillable.
Bonus:
/tickets/999 affiche une erreur 404, car le ticket 999 n'existe pas dans la base.