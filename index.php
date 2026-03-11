<?php
require 'database.php';
require 'article.php';

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $limit = isset($_POST['limit']) ? (int)$_POST['limit'] : 5;
    $sortby = isset($_POST['sortby']) ? $_POST['sortby'] : 'id';
    $sort = isset($_POST['sort']) ? $_POST['sort'] : 'asc';

    $query = "SELECT * FROM article ORDER BY $sortby $sort LIMIT :limit";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>

<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
<select name="limit" id="limit">
    <option value="5">5</option>
    <option value="10">10</option>
    <option value="20">20</option>
    <option value="50">50</option>
</select>
<select name="sortby" id="sortby">
    <option value="id">ID</option>
    <option value="tittle">Tittle</option>
    <option value="id_user">UserID</option>
</select>
<select name="sort" id="sort">
    <option value="asc">asc</option>
    <option value="desc">desc</option>
</select>

<button type="submit">show articles</button>
<a href="create.php" class="button-link">Create Article</a>
</form>
<?php
echo "<table border='1'>
<tr><th>ID</th><th>Tittle</th><th>Content</th><th>UserID</th></tr>";
foreach ($articles as $article) {
    echo "<tr><td>{$article['id']}</td><td>{$article['tittle']}</td><td>{$article['content']}</td><td>{$article['id_user']}</td></tr>";
}
echo "</table>";

