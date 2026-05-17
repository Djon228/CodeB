<?php require "admin_only.php";

$s=$_GET['status']??''; $c=$_GET['category']??''; $q=$_GET['search']??'';

header("Content-Type:text/csv");
header("Content-Disposition:attachment; filename=export_adverts.csv");

$out=fopen("php://output","w");
fputcsv($out,["ID","Title","Category","Price","Phone","Email","Text","Published"]);

$sql="SELECT adverts.*,categories.name cat,users.phone phone,users.email email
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

foreach(all($sql,$p) as $r)
    fputcsv($out,[$r['id'],$r['title'],$r['cat']?:$r['category'],$r['price'],$r['phone'],$r['email']?:$r['author'],$r['text'],$r['published_at']??'']);