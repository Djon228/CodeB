<?php require "db.php";

function all($sql,$p=[]){
    global $pdo;
    $s=$pdo->prepare($sql);
    $s->execute($p);
    return $s->fetchAll();
};
function one($sql,$p=[]){
    return all($sql,$p)[0] ?? null;
};
function val($sql,$p=[]){
    global $pdo;
    $s=$pdo->prepare($sql);
    $s->execute($p);
    return $s->fetchColumn();
};
function run($sql,$p=[]){
    global $pdo;
    $s=$pdo->prepare($sql);
    return $s->execute($p);
};