<?php

use \App\Models\Category;

function getCategoryList(){

    $category = Category::all();

    return $category;
}

function dateFormat($date){

    if($date){
        return date('d F Y h:i',strtotime($date));
    }
    return false;
    
}



?>