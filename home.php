<?php require "header.php"; require "admin_only.php";

$m = val("SELECT COUNT(*) FROM adverts WHERE status='moderation'");
$p = val("SELECT COUNT(*) FROM adverts WHERE status='published'");
$d = val("SELECT COUNT(*) FROM adverts WHERE status='declined'");
$u = val("SELECT COUNT(*) FROM users");

$top = all("
    SELECT * FROM adverts
    WHERE status='published'
    ORDER BY views_count DESC
    LIMIT 10
");
?>
<h3>Home page</h3>
<p>User: <?= $_SESSION['name'] ?></p>
<p>Moderator:<?= $m?></p>
<p>Pudlished:<?= $p?></p>
<p>Declined:<?= $d?></p>
<p>Users:<?= $u?></p>
<h3>TOP 10</h3>
<table border="1">
    <tr>
        <th>Id</th><th>title</th><th>Views</th>
    </tr>
    <?php foreach($top as $a): ?>
        <tr>
    <td><?= $a['id'] ?></td>
    <td><?= $a['title'] ?></td>
    <td><?= $a['views_count'] ?></td>
        </tr>
    <?php endforeach ?>
    
</table>