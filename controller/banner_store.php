<?php
session_start();
include_once "../database/env.php";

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
$imageExt = null;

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

    } else if ($image['size']/1000 > 2000) {

    $errors['image_error'] = "Image should be within 2000kb";
    }
       

    }


    if(count($errors) > 0){
        $_SESSION['form_errors'] = $errors;
        header("Location: ../admin/banner.php" );
    } else {
        $query = "SELECT * from banners";
        $res = mysqli_query($db, $query);
        if(mysqli_num_rows($res) > 0){
        $oldBanner = mysqli_fetch_assoc($res);
        
        //Has CV
        $cvDelete = '../' .  $oldBanner['cv'];
        if($oldBanner['cv'] && file_exists($cvDelete)){
            unlink($cvDelete);
        }
        //Has image

        $imgDelete = '../' .  $oldBanner['image'];
        if($oldBanner['image'] && file_exists($imgDelete)){
            unlink($imgDelete);

        }
        
        $query = "DELETE FROM `banners` ";
        mysqli_query($db,$query);

        }
        //cv upload
    $cvPath = null;
    $imagePath = null;
    
        if($cv['size'] > 0){
            if(!file_exists('../uploads')){
              mkdir('../uploads');
            }
            echo " CV uploaded successfully";
            $cvName = uniqid() . ".$cvExt";
            $cvPath = "uploads/$cvName";
           $uploadFile = move_uploaded_file($cv['tmp_name'], "../uploads/". $cvName );
            
        }

         //image upload
        if($image['size'] > 0){
            if(!file_exists('../uploads')){
              mkdir('../uploads');
            }

            echo " Image uploaded successfully";
            $imageName = uniqid() . ".$imageExt";
            $imagePath = "uploads/$imageName";
           $uploadFile = move_uploaded_file($image['tmp_name'], "../uploads/". $imageName );
           
        }

        // database store
  $query = "INSERT INTO `banners`(`job_type`, `moto`, `title`, `short_description`, `cta_text`, `cta_link`, `cv`, `experience`, `projects`, `client`, `image`) VALUES ('$job_type','$Motto','$title','$short_description','$cta_text','$cta_link','$experience','$projects','$client','$cvPath','$imagePath')";

  $res = mysqli_query($db, $query);

  header("Location: ../admin/banner.php");

exit();

}
    



// echo "<pre>";
// print_r($errors);



//pathinfo





?>