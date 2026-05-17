<?php require "header.php"; require "admin_only.php";

$s=$_GET['status']??'';
$c=$_GET['category']??'';
$q=$_GET['search']??'';

$sql="SELECT adverts.*,categories.name cat,users.name user
FROM adverts
LEFT JOIN categories ON adverts.category=categories.id
LEFT JOIN users ON adverts.author=users.email
WHERE 1";

$p=[];

if($s){$sql.=" AND adverts.status=?";$p[]=$s;}
if($c){$sql.=" AND adverts.category=?";$p[]=$c;}
if($q){
    $sql.=" AND (title LIKE ? OR text LIKE ? OR categories.name LIKE ? OR users.name LIKE ?)";
    $p=array_merge($p,["%$q%","%$q%","%$q%","%$q%"]);
}

$ads=all($sql." ORDER BY adverts.id",$p);
$cats=all("SELECT * FROM categories");
?>

<h3>Adverts</h3>

<form>
<input name="search" value="<?= $q ?>" placeholder="search">

<select name="status">
<option value="">All</option>
<?php foreach(["moderation","published","declined"] as $x): ?>
<option <?= $s==$x?'selected':'' ?>><?= $x ?></option>
<?php endforeach ?>
</select>

<select name="category">
<option value="">All categories</option>
<?php foreach($cats as $x): ?>
<option value="<?= $x['id'] ?>" <?= $c==$x['id']?'selected':'' ?>><?= $x['name'] ?></option>
<?php endforeach ?>
</select>

<button>Filter</button>
<a href="export_adverts.php?status=<?= $s ?>&category=<?= $c ?>&search=<?= $q ?>">Export</a>
</form>

<table border="1" cellpadding="8">
<tr>
<th>ID</th><th>Title</th><th>Category</th><th>Author</th><th>Status</th><th>Views</th><th>Paid</th><th>Action</th>
</tr>

<?php foreach($ads as $a): ?>
<tr>
<td><?= $a['id'] ?></td>
<td><?= $a['title'] ?></td>
<td><?= $a['cat'] ?: $a['category'] ?></td>
<td><?= $a['user'] ?: $a['author'] ?></td>
<td><?= $a['status'] ?></td>
<td><?= $a['views_count'] ?></td>
<td><?= $a['paid_services'] && $a['paid_services']!="[]" ? "PAID" : "-" ?></td>
<td><a href="advert.php?id=<?= $a['id'] ?>">Open</a></td>
</tr>
<?php endforeach ?>
</table>