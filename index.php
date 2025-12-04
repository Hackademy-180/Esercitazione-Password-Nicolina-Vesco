<?php

$pwd = readline("Inserisci la tua password:");

function check_length($string){
    $length = strlen($string);
    if($length >=8 ){
        return true;
    }else{
        echo "La password deve essere almeno di 8 caretteri";
        return false;
    }

}

function check_number($string){
    for ($i=0; $i < strlen($string); $i++){
        if(is_numeric($string[$i])){
            return true;
        }
    }
    echo "La password deve contenere almeno un numero \n";
    return false;
}    


// check_number($pwd);

function check_uppercase($string){
    for ($i=0; $i < strlen($string); $i++){
        if(ctype_upper($string[$i])){
            return true;
        }
    }   
    echo "La password deve contenere almeno una maiuscola \n";
    return false;
}

// check_uppercase($pwd);

function check_special_chars($string){
    $special_chars=["!", "@", "?"];
    for ($i=0; $i < strlen($string); $i++){
        if(in_array($string[$i], $special_chars)){
            return true;
        }
    }   
    echo "La password deve contenere un carattere speciale \n";
    return false;
}

function check_password($string){
    $check_length=check_length($string);
    $check_number=check_number($string);
    $check_uppercase=check_uppercase($string);
    $check_special_chars = check_special_chars($string);

    if($check_length && $check_number && $check_uppercase && $check_special_chars){
        echo "La password è valida \n";
        return true;
    }else{
        echo "La password non è valida \n";
        return false;

    }
}

// $final_check=check_password($pwd);

do{
    $final_check=check_password($pwd);
    if(!$final_check)
        $pwd=readline("Inserisci nuovamente la password:");
}while($final_check === false);
    echo "Benvenuto sul nostro sito \n";



