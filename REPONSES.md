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

## Séance 4 — N+1

### Mesure AVANT (`with('category')` absent)

- **Nombre de requêtes SQL sur `/` :** 20 requêtes (1 requête pour récupérer le jeu à la une, 1 pour sa catégorie, 1 pour ses plateformes, 1 pour les 6 jeux mieux notés, 1 pour le `count(*)` de pagination, 1 pour les 9 jeux de la page, 1 pour les catégories, puis **13 requêtes répétées** dans les boucles pour charger la catégorie de chaque carte).
- **Requête répétée :**

```sql
select * from `categories` where `categories`.`id` = ? limit 1
```

### Mesure APRÈS (`with('category')` ajouté)

- **Nombre de requêtes SQL sur `/` :** 8 requêtes au total.
- **Gain constaté :** 12 requêtes éliminées sur la page d'accueil (et un nombre de requêtes désormais constant, même si le catalogue passe à 500 jeux).
- **Ce que `with('category')` a changé dans le SQL :** Au lieu d'exécuter une requête `SELECT ... WHERE id = ?` à chaque tour de boucle, Eloquent regroupe tous les identifiants de catégories nécessaires et les charge d'un seul coup avec une clause `WHERE categories.id IN (...)`.

---

## Séance 4 — Sous le capot

### C1 — D'où vient `when()`

**Question 1** (`Illuminate/Database/Eloquent/Builder.php` → `Illuminate/Database/Concerns/BuildsQueries.php` → `Illuminate/Conditionable/Traits/Conditionable.php` → `when`)
La classe `Illuminate\Database\Eloquent\Builder` utilise le trait `BuildsQueries`, qui lui-même utilise le trait `Conditionable` (dans `Illuminate/Conditionable/Traits/Conditionable.php`), où est définie la méthode `when`.

**Question 2** (`Illuminate/Conditionable/Traits/Conditionable.php` → `when`)
Quand la valeur passée est « falsy » (`null`, `false`, chaîne vide `''`), la condition `if ($value)` est fausse et la méthode exécute `return $this;` à la fin : elle renvoie l'instance courante du Query Builder sans l'avoir modifiée, ce qui permet de continuer à chaîner `->orderByDesc(...)` sans erreur.

**Question 3** (`Illuminate/Conditionable/Traits/Conditionable.php` → `when`)

- La closure reçoit **deux arguments** : `$this` (l'instance du Query Builder en cours) et `$value` (la valeur évaluée de la condition).
- Grâce à l'opérateur `?? $this`, si la closure ne retourne rien (renvoie `null`), `when()` retourne automatiquement `$this` pour préserver le chaînage fluide.

**Question 4** (`Illuminate/Conditionable/Traits/Conditionable.php` → `when`)

- **Prédiction :** `select * from `games`where`featured` = ?` (la condition `rating > 9` est ignorée car la valeur passée à `when` est `null`).
- **Résultat réel via `toSql()` :**

```sql
select * from `games` where `featured` = ?
```

---

### C2 — Comment `paginate()` fabrique les pages

**Question 5** (`Illuminate/Database/Eloquent/Builder.php` → `paginate`)

- `Paginator::resolveCurrentPage($pageName)` : récupère le numéro de la page demandée depuis les paramètres de l'URL (par défaut `?page=`). - `$this->toBase()->getCountForPagination()` : exécute une requête `select count(*)` pour connaître le nombre total d'enregistrements et calculer le nombre total de pages.
- `$this->forPage($page, $perPage)` : restreint la requête SQL aux seuls résultats de la page courante via `LIMIT` et `OFFSET`.  
  **Question 6** (`Illuminate/Database/Eloquent/Builder.php` → `paginate`) `Game::paginate(5)` déclenche **2 requêtes SQL** : ``sql select count(*) as aggregate from `games` select * from `games` limit 5 offset 0 ``  
  **Question 7** (`Illuminate/Database/Query/Builder.php` → `forPage`) Pour `?page=3` avec `5` éléments par page, `forPage(3, 5)` calcule `offset = (3 - 1) * 5 = 10` et produit les clauses SQL `limit 5 offset 10`.  
  **Question 8** (`Illuminate/Database/Eloquent/Builder.php` → `paginate` / `LengthAwarePaginator`) Sur la base actuelle (26 jeux) avec `Game::paginate(5)` : - `$p->total()` → `26`
- `$p->currentPage()` → `1` - `$p->lastPage()` → `6`
- `$p->perPage()` → `5` - `get_class($p)` → `Illuminate\Pagination\LengthAwarePaginator`

**Question 9** (`Paginator::resolveCurrentPage` → `Builder::paginate` → `Query\Builder::forPage` → `LengthAwarePaginator`)
Lorsque le navigateur demande `?page=2`, `Builder::paginate()` lit le numéro de page via `Paginator::resolveCurrentPage()`, puis exécute une première requête `select count(*)` pour connaître le total d'éléments. Il applique ensuite `forPage(2, 5)` pour n'extraire que les lignes de cette page via `LIMIT` et `OFFSET`, et emballe les résultats dans un objet `LengthAwarePaginator`. Enfin, dans la vue Blade, l'appel à `$games->links()` génère le HTML des liens de navigation entre les pages.

## Séance 5 — Sous le capot

### C1 — Qui refuse la requête sans jeton ?

**Chemin :** `Illuminate/Foundation/Http/Middleware/VerifyCsrfToken.php` → méthodes `handle()`, `isReading()`, `tokensMatch()`, `getTokenFromRequest()`

- **Conditions qui laissent passer une requête :** Dans `handle()`, Laravel laisse passer la requête sans vérifier le jeton si la méthode HTTP est en lecture seule (`isReading($request)`), si l'application tourne en environnement de tests unitaires (`runningUnitTests()`), si l'URI figure dans `$except` (`inExceptArray($request)`), ou si `tokensMatch($request)` renvoie `true`.
- **Pourquoi un `GET` n'est-il jamais vérifié ?** La méthode `isReading($request)` vérifie `in_array($request->method(), ['HEAD', 'GET', 'OPTIONS'])`. Ces verbes étant censés être idempotents (sans écriture ni modification en base), ils sont exemptés de contrôle CSRF.
- **D'où vient le jeton auquel `_token` est comparé ?** `getTokenFromRequest($request)` récupère le jeton envoyé (`_token` dans le formulaire ou en-tête `X-CSRF-TOKEN`) et `tokensMatch()` le compare via `hash_equals()` au jeton stocké dans la session de l'utilisateur (`$request->session()->token()`).

---

### C2 — Comment `_method=PUT` devient un PUT ?

**Chemin :** `vendor/symfony/http-foundation/Request.php` → méthodes `getMethod()`, `enableHttpMethodParameterOverride()`

- **À quelle condition le champ `_method` est-il pris en compte ?** Dans `getMethod()`, lorsque la méthode HTTP réelle de la requête est `POST` (`'POST' === $this->method`) et que la surcharge est activée (`self::$httpMethodParameterOverride`, activée par défaut au démarrage de Laravel), Symfony lit le paramètre `_method` dans la requête (`$this->request->get('_method')`) ou l'en-tête `X-HTTP-METHOD-OVERRIDE` et le valide parmi les verbes autorisés (`PUT`, `DELETE`, `PATCH`, etc.).
- **Que se passerait-il avec un `GET` portant `_method=DELETE` ?** Rien : le bloc `if ('POST' === $this->method)` n'est exécuté que si la requête initiale est un `POST`. Sur une requête `GET`, le paramètre `_method` est totalement ignoré et la méthode reste `GET`.

---

### C3 — Comment `{game}` devient un `Game` ?

**Chemin :** `Illuminate/Routing/ImplicitRouteBinding.php` → méthode `resolveForRoute()` ; `Illuminate/Database/Eloquent/Model.php` → méthodes `resolveRouteBinding()`, `resolveRouteBindingQuery()`

- **Comment Laravel sait-il que le paramètre est un modèle ?** Dans `ImplicitRouteBinding::resolveForRoute()`, Laravel inspecte les paramètres typés de la méthode du contrôleur (`$route->signatureParameters(['subClass' => UrlRoutable::class])`). Comme `Model` implémente l'interface `UrlRoutable`, il repère que `$game` attend une instance de `App\Models\Game`.
- **Quelle méthode du modèle charge l'enregistrement ?** Laravel appelle `$instance->resolveRouteBinding($parameterValue, $route->bindingFieldFor($parameterName))` sur le modèle, qui exécute la requête via `resolveRouteBindingQuery()` puis `->first()`.
- **Quelle exception produit la 404 ?** Si aucun enregistrement ne correspond en base (`! $model`), `ImplicitRouteBinding` lève `(new ModelNotFoundException)->setModel(get_class($instance), [$parameterValue])`, que le gestionnaire d'exceptions de Laravel convertit automatiquement en réponse HTTP **404 Not Found**.

## Séance 6 — Sous le capot

### C1 — Qui vous renvoie vers `/login` ?

**Chemin :** `Illuminate/Auth/Middleware/Authenticate.php` → méthodes `handle()`, `authenticate()`, `unauthenticated()` ; `Illuminate/Foundation/Exceptions/Handler.php` → méthode `unauthenticated()`

- **Exception levée par le middleware :** Lorsque aucun guard ne parvient à authentifier l'utilisateur, `Authenticate::unauthenticated()` lève une `Illuminate\Auth\AuthenticationException` (en lui passant la liste des `$guards` et l'URL de redirection obtenue via `redirectTo($request)`).
- **Transformation en redirection :** C'est le gestionnaire d'exceptions `Handler::unauthenticated()` qui intercepte cette exception et retourne `redirect()->guest($exception->redirectTo($request) ?? route('login'))`.
- **Pourquoi la route doit s'appeler `login` :** Par défaut, si aucune URL personnalisée n'est définie dans `Authenticate::redirectTo()`, le repli (`??`) appelle `route('login')` pour résoudre l'URL de connexion. Si aucune route ne porte le nom `login`, Laravel lève une `RouteNotFoundException`.
- **Requête attendant du JSON :** Dans `Handler::unauthenticated()`, la condition `$this->shouldReturnJson($request, $exception)` est vraie (en-tête `Accept: application/json`), et Laravel renvoie directement une réponse HTTP **401 Unauthorized** au format JSON (`response()->json(['message' => $exception->getMessage()], 401)`).

---

### C2 — Comment `Auth::attempt()` vérifie le mot de passe ?

**Chemin :** `Illuminate/Auth/SessionGuard.php` → méthodes `attempt()`, `hasValidCredentials()`, `login()` ; `Illuminate/Auth/EloquentUserProvider.php` → méthodes `retrieveByCredentials()`, `validateCredentials()`

- **Ordre de vérification :** `SessionGuard::attempt()` commence par chercher l'utilisateur en base via `$this->provider->retrieveByCredentials($credentials)` (qui filtre sur tous les champs sauf `password`). Ce n'est qu'une fois l'utilisateur trouvé qu'il appelle `hasValidCredentials($user, $credentials)`, qui délègue à `EloquentUserProvider::validateCredentials()`.
- **Méthode qui compare la saisie à l'empreinte :** `EloquentUserProvider::validateCredentials()` appelle `$this->hasher->check($plain, $user->getAuthPassword())`, qui utilise l'algorithme de hachage configuré (Bcrypt/Argon2) pour vérifier le mot de passe en clair contre le hash stocké en base.
- **Action en cas de succès :** Si `hasValidCredentials()` renvoie `true`, `attempt()` appelle `$this->login($user, $remember)` pour enregistrer l'identifiant de l'utilisateur dans la session (et créer le cookie _remember me_ si demandé), déclenche l'événement `Validated`/`Login`, et retourne `true`.

---

### C3 — Où la valeur liée quitte-t-elle le SQL ?

**Chemin :** `Illuminate/Database/Connection.php` → méthodes `select()`, `bindValues()`, `prepareBindings()`

- **Envoi du texte SQL vs valeurs :** Dans `Connection::select()`, le texte de la requête contenant les marqueurs `?` est d'abord envoyé seul au moteur de base de données via `$statement = $this->getPdoForSelect($useReadPdo)->prepare($query)`. Les valeurs sont ensuite transmises séparément via `$this->bindValues($statement, $this->prepareBindings($bindings))`, avant l'exécution finale `$statement->execute()`.
- **Classe PHP qui fait le travail :** C'est la classe native de PHP **`PDOStatement`** (via sa méthode `$statement->bindValue(...)` appelée dans la boucle de `Connection::bindValues()`).
- **Pourquoi une apostrophe ne peut plus fermer la chaîne SQL :** Avec `prepare()`, le SGBD a déjà analysé et compilé l'arbre syntaxique de la requête SQL avant même de recevoir les paramètres. Les valeurs liées via `bindValue()` sont traitées strictement comme des données littérales typées (`PDO::PARAM_STR`, `PDO::PARAM_INT`, etc.) et ne sont jamais réinterprétées comme du code SQL.
