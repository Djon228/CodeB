<?php require "header.php";require "admin_only.php";

$q = $_GET['search']??'';

$sql="SELECT users.*,COUNT(adverts.id) cnt
FROM users
LEFT JOIN adverts
ON users.email=adverts.author
AND adverts.status='published'";

$p=[];

if($q){
    $sql.="WHERE users.id=? OR users.phone=? OR users.email=?";
    $p=[$q,$q,$q];
};
$u=all($sql."GROUP BY users.id",$p);
?>
<h3>Users</h3>
<form action="">
    <input name="search" value="<?= $q ?>" placeholder="іздеу">
    <button>Іздеу</button>
</form>
<table>
    <tr>
        <th>Id</th><th>Name</th><th>Phone</th><th>email</th><th>published</th>
    </tr>
    <?php foreach($u as $x): ?>
        <tr>
            <td><?= $x['id'] ?></td>
            <td><?= $x['name'] ?></td>
            <td><?= $x['phone'] ?></td>
            <td><?= $x['email'] ?></td>
            <td><?= $x['cnt'] ?></td>
        </tr>
    <?php endforeach ?>
</table>