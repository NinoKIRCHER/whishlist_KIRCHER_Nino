## Séance 3 — Sous le capot

### C1 — Comment `Game` devine sa table

**Question 1** (`Illuminate/Database/Eloquent/Model.php` → `getTable`)

```php
return $this->table ?? Str::snake(Str::pluralStudly(class_basename($this)));
```

Si `$this->table` est défini (non `null`), Eloquent utilise ce nom. Sinon, l'opérateur `??` bascule sur l'expression de droite pour calculer le nom de la table à partir du nom de la classe.

**Question 2** (`Illuminate/Database/Eloquent/Model.php` → `getTable`)

- `class_basename(App\Models\Game::class)` → `'Game'`
- `Str::pluralStudly('Game')` → `'Games'`
- `Str::snake('Games')` → `'games'`
- `(new App\Models\Game)->getTable()` → `'games'`

**Question 3** (`Illuminate/Database/Eloquent/Model.php` → `getTable`)

- Prédiction : `game_reviews`
- Vérification : `GameReview` → `GameReviews` → `game_reviews`

**Question 4** (`Illuminate/Database/Eloquent/Model.php` → `getTable`)

```php
protected $table = 'nom_de_ma_table';
```

---

### C2 — Comment `belongsToMany` devine la table pivot

**Question 5** (`Illuminate/Database/Eloquent/Concerns/HasRelationships.php` → `belongsToMany`)
Lorsque `$table` vaut `null`, Laravel appelle `$this->joiningTable($related,$instance)`.

**Question 6** (`Illuminate/Database/Eloquent/Concerns/HasRelationships.php` → `joiningTable`)
Les deux segments empilés dans `$segments` sont `'platform'` (modèle lié) et `'game'` (modèle courant).
**Question 7** (`Illuminate/Database/Eloquent/Concerns/HasRelationships.php` → `joiningTable`) `sort($segments)` trie les segments par ordre alphabétique, et `strtolower(implode('_', $segments))` les assemble en minuscules avec un `_` (`game_platform`).
**Question 8** (`Illuminate/Database/Eloquent/Concerns/HasRelationships.php` → `joiningTable`) - Avant `sort` (depuis `Platform::games()`) : `['game', 'platform']` (ou inversé selon l'ordre d'empilement) - Après `sort` : `['game', 'platform']` Le tri alphabétique garantit que les deux côtés de la relation (`Game::platforms()` et `Platform::games()`) tombent exactement sur le même nom de table (`game_platform`) sans avoir à le préciser.
**Question 9** (`Illuminate/Database/Eloquent/Concerns/HasRelationships.php` → `joiningTable`) `(new App\Models\Game)->joiningTable(App\Models\Platform::class)` renvoie `'game_platform'`.
**Question 10** (`Illuminate/Database/Eloquent/Concerns/HasRelationships.php` → `joiningTable`) Segments `'user'` et `'game'` → triés par ordre alphabétique → `game_user`. --- ### C3 — `$game->title` et `$game->category` : deux lectures, deux chemins
**Question 11** (`Illuminate/Database/Eloquent/Model.php` → `__get`) PHP appelle automatiquement la méthode magique `__get($key)` lorsqu'on accède à une propriété absente de la classe. Elle redirige vers `$this->getAttribute($key)`.

**Question 12** (`Illuminate/Database/Eloquent/Concerns/HasAttributes.php` → `getAttribute`)

- Le test `if ($this->hasAttribute($key))` vérifie si c'est une colonne (ou un cast/mutateur) et appelle `getAttributeValue($key)`. - Sinon, `$this->isRelation($key) \vert{}\vert{}$this->relationLoaded($key)` vérifie si c'est une relation et appelle `getRelationValue($key)`.
- Les valeurs des colonnes sont stockées dans le tableau `$this->attributes`.
  **Question 13** (`Illuminate/Database/Eloquent/Concerns/HasAttributes.php` → `getAttribute`) - `$game->title` : `$this->hasAttribute('title')` est vrai → appelle `getAttributeValue('title')` et lit `$this->attributes['title']`.
- `$game->category` : `$this->hasAttribute('category')` est faux, `$this->isRelation('category')` est vrai → appelle `getRelationValue('category')`.
  **Question 14** (`Illuminate/Database/Eloquent/Concerns/HasAttributes.php` → `getRelationshipFromMethod`) La ligne `$relation = $this->$method();` appelle la méthode `category()` définie dans `App\Models\Game`.

**Question 15** (`Illuminate/Database/Eloquent/Concerns/HasAttributes.php` → `getRelationshipFromMethod`)
Laravel lève une `LogicException` avec le message :
`App\Models\Game::category must return a relationship instance, but "null" was returned. Was the "return" keyword used?`

**Question 16** (`Illuminate/Database/Eloquent/Concerns/HasAttributes.php` → `getRelationValue` / `getRelationshipFromMethod`)

- Avant `$g->category` : `$g->relationLoaded('category')` renvoie `false`. - Après `$g->category` : `$g->relationLoaded('category')` renvoie `true`. Le résultat a été mis en cache dans `$this->relations` grâce à la ligne `$this->setRelation($method, $results);`.
  **Question 17** (`Illuminate/Database/Eloquent/Concerns/HasAttributes.php` → `getRelationValue`) - Nombre de requêtes : `2` (une pour `Game::first()`, une pour charger `category`). - La deuxième lecture ne refait pas de requête SQL car `if ($this->relationLoaded($key))` est vrai dans `getRelationValue`, donc Eloquent retourne directement `$this->relations['category']`.

**Question 18** (`Illuminate/Database/Eloquent/Concerns/HasAttributes.php` → `getRelationValue`)
Avec 20 jeux, il y aura **21 requêtes SQL** (1 pour récupérer les 20 jeux + 20 requêtes pour récupérer la catégorie de chaque jeu).

**Question 19** (`Model::__get` → `HasAttributes::getAttribute` → `getRelationValue` → `getRelationshipFromMethod`)
Quand la vue lit `$game->category`, PHP passe par `__get('category')` qui appelle `getAttribute('category')`. Comme `'category'` n'est pas dans `$this->attributes`, Eloquent appelle `getRelationValue` puis `getRelationshipFromMethod`, qui exécute `Game::category()`. Eloquent lance ensuite la requête SQL via `$relation->getResults()`, stocke l'objet `Category` en mémoire dans `$this->relations['category']` avec `setRelation()`, et le renvoie pour afficher `->name`.
