<?php
session_start();

$job_type = $_REQUEST['job_type'];
$Motto = $_REQUEST['Motto'];
$title = $_REQUEST['title'];
$short_description = $_REQUEST['short_description'];
$cta_text = $_REQUEST['cta_text'];
$cta_link = $_REQUEST['cta_link'];
$experience = $_REQUEST['experience'];
$projects = $_REQUEST['projects'];
$client = $_REQUEST['client'];
// File inputs (from $_FILES)
$cv = $_FILES['cv'];
$image = $_FILES['image'];
$errors = [];
$cvExt = null;

// echo"<pre>";
// print_r($_FILES);
// exit();



if($cv['size']>0){
    // echo " CV found";

    $cvPath = (pathinfo($cv['name']));
    $cvExt = $cvPath['extension'];

    if( $cvExt != 'pdf' && $cvExt != 'jpeg'){
       
    $errors['cv_error'] = "Files are not supoorted. Upload pdf,jpeg files only";

    }
    
}


if($image['size']>0){

    $imagePath = (pathinfo($image['name']));
    $imageExt = $imagePath['extension'];
    $suportedTypes = ['jpg','svg','webp','png'];

    if(!in_array($imageExt ,$suportedTypes )){

    $errors['image_error'] = "Image are not supoorted.Supported image are ".join( "," , $suportedTypes) ;

    } else if ($image['size']/1000 > 1000) {

    $errors['image_error'] = "Image should be within 200kb";
    }
       

    }


    if($errors > 0){
        $_SESSION['form_errors'] = $errors;
        header("Location: ../admin/banner.php" );
    }else{
        if($cv['size']>0){
            if(!file_exists('../uploads')){
              mkdir('../uploads');
            }
            
            $cvName = uniqid() . ".$cvExt";
           $uploadFile = move_uploaded_file($cv['tmp_name'], "../uploads". $cvName );
           echo $uploadFile;
        }
    }
    


// echo "<pre>";
// print_r($errors);



//pathinfo






