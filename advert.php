<?php require "header.php"; require "admin_only.php";

$id=$_GET['id'];

if(isset($_POST['status'])) run("UPDATE adverts SET status=? WHERE id=?",[$_POST['status'],$id]);

$a=one("SELECT adverts.*,categories.name c,users.name u,users.phone p,users.email e
FROM adverts
LEFT JOIN categories ON adverts.category=categories.id
LEFT JOIN users ON adverts.author=users.email
WHERE adverts.id=?",[$id]);

$ph=json_decode($a['photos'],1)?:[];
$sv=json_decode($a['paid_services'],1)?:[];

if(isset($_POST['add'])){
    $sv[]=["type"=>$_POST['type'],"start"=>$_POST['start'],"end"=>$_POST['end']];
    run("UPDATE adverts SET paid_services=? WHERE id=?",[json_encode($sv),$id]);
    header("Location:?id=$id");
}

if(isset($_GET['off'])){
    unset($sv[$_GET['off']]);
    run("UPDATE adverts SET paid_services=? WHERE id=?",[json_encode($sv),$id]);
    header("Location:?id=$id");
}
?>

<h3><?= $a['title'] ?></h3>

<p>ID:<?= $a['id'] ?></p>
<p>Text:<?= $a['text'] ?></p>
<p>Price:<?= $a['price'] ?></p>
<p>Views:<?= $a['views_count'] ?></p>
<p>Category:<?= $a['c'] ?></p>
<p>Status:<?= $a['status'] ?></p>

<?php foreach($ph as $x): ?>
<img src="images/<?= $x ?>" width="120">
<?php endforeach ?>

<h3>Author</h3>
<p><?= $a['u'] ?> | <?= $a['p'] ?> | <?= $a['e'] ?></p>

<form method="post">
<?php if($a['status']=="moderation"): ?>
<button name="status" value="published">Publish</button>
<button name="status" value="declined">Decline</button>
<?php elseif($a['status']=="published"): ?>
<button name="status" value="declined">Decline</button>
<?php endif ?>
</form>

<h3>Services</h3>

<?php foreach($sv as $i=>$x): ?>
<p>
<?= $x['type'] ?> <?= $x['start'] ?> <?= $x['end'] ?>
<a href="?id=<?= $id ?>&off=<?= $i ?>">X</a>
</p>
<?php endforeach ?>

<form method="post">
<select name="type"><option>top</option><option>vip</option></select>
<input type="date" name="start">
<input type="date" name="end">
<button name="add">Add</button>
</form>