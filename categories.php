<?php require "header.php"; require "admin_only.php";
if(isset($_POST['add'])) run ("INSERT INTO categories VALUES (?,?)", [$_POST['id'], $_POST['name']]);

if(isset($_POST['update'])) run ("UPDATE categories SET name=? WHERE id=?", [$_POST['name'], $_POST['id']]);

$edit = isset($_GET['edit'])?one("SELECT * FROM categories WHERE id=?", [$_GET['edit']]):0;


if(isset($_GET['delete']))
val("SELECT COUNT(*) FROM adverts WHERE category=?",[$_GET['delete']])
? $e="Cannot delete"
: run("DELETE FROM categories WHERE id=?",[$_GET['delete']]);

$cats = all("SELECT categories.*,COUNT(adverts.id) cnt
FROM categories
LEFT JOIN adverts ON categories.id=adverts.category
AND adverts.status='published'
GROUP BY categories.id");


?>
<?= $e ?? '' ?>

<form method="post">
    <input name="id" value="<?= $edit['id'] ?? ''?>" <?= $edit?'readonly':''?>>
    <input name="name" value="<?= $edit['name'] ?? ''?>">
    <button name="<?= $edit?'update':'add'?>"><?= $edit? 'Update': 'Add'?></button>
</form>

<table border="1"> 
    <?php foreach($cats as $c):?>
        <tr>
            <td><?= $c['id']?></td>
            <td><?= $c['name']?></td>
            <td><?= $c['cnt']?></td>

            <td>
                <a href="?edit=<?= $c['id']?>">edit</a>
                <a href="?delete=<?= $c['id'] ?>">delete</a>    
            </td>
        </tr>

    <?php endforeach ?>

        
</table>