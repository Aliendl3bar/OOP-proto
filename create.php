<?php   
require 'database.php';
require 'article.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tittle = $_POST['tittle'];
    $content = $_POST['content'];
    $status_public = isset($_POST['status_public']) ? (int)$_POST['status_public'] : 0;
    $id_user = isset($_POST['id_user']) ? (int)$_POST['id_user'] : 0;

    $article = new article();
    $article->setTittle($tittle);
    $article->setContent($content);
    $article->setStatus_public($status_public);
    $article->setId_user($id_user);
    $article->save();
    header("Location: index.php");
    exit();
}

?>
<form action = "<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
    <input type="input" name="tittle" placeholder="Title">
    <br>
    <input type="text" name="content" placeholder="Content">
    <br>
    <select name="status_public">
        <option value="1">Public</option>
        <option value="0">Private</option>
    </select>
    <br>
    <input type="number" name="id_user" placeholder="User ID">
    <br>
    <button type="submit">Create Article</button>
</form>