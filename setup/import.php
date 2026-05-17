<?php require "../db.php";

function imp($file,$sql){
    global $pdo;
    if(($h=fopen($file,"r"))!==false){
        fgetcsv($h);
        while(($d=fgetcsv($h,5000,","))!==false)
            $pdo->prepare($sql)->execute($d);
            fclose($h);
        echo basename($file)."OK<br>";
    }
};

imp("../database/users.csv",
    "INSERT INTO users(name,email,phone,password,role)
    VALUES(?,?,?,?,?)"    
);
imp("../database/adverts.csv",
    "INSERT INTO adverts(title,text,status,price,views_count,category,author,photos,paid_services)
    VALUES(?,?,?,?,?,?,?,?,?)"    
);
imp("../database/categories.csv",
    "INSERT INTO categories(id,name)
    VALUES(?,?)"    
);