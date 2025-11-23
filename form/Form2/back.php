
<?php
$target_dir = "img/";
$target_file = $target_dir . basename($_FILES["FileToUpload"]["name"]);
$uploadOk = 1;
$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

if(isset($_POST["add"])){
  $check = getimagesize($_FILES["FileToUpload"]["tmp_name"]);
    if($check !== false) {
    echo "File is an image - " . $check["mime"] . ".";
    $uploadOk = 1;
  }else{
    echo  "file is NOT an  image.";
    $uploadOk = 0;
  }
}
  if (file_exists($target_file)) {
  echo "Sorry, file already exists.";
  $uploadOk = 0;
}
if ($_FILES["FileToUpload"]["size"] > 500000) {
  echo "Sorry, your file is too large.";
  $uploadOk = 0;
}
if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
&& $imageFileType != "gif" ) {
  echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
  $uploadOk = 0;
}
// if ($uploadOk == 0) {
//   echo "Sorry, your file was not uploaded.";
// }else{
   if (move_uploaded_file($_FILES["FileToUpload"]["tmp_name"], $target_file)) {
    
    echo "The file ". htmlspecialchars( basename( $_FILES["FileToUpload"]["name"])). " has been uploaded.";
    
  } else {
    echo "Sorry, there was an error uploading your file.";
  }
// }
if($uploadOk == 1) { ?>
    <img src="<?php echo $target_file; ?>" alt="Profile Image">
<?php } 

$fname = $lname = $age = $citizen = $Address = $contact_num = $email = $gender = "";
if ($_SERVER["REQUEST_METHOD"] == "POST"){
  $fname = test_input($_POST["fname"]);
  $lname = test_input($_POST["lname"]);
  $age = test_input($_POST["age"]);
  $citizen = test_input($_POST["citizen"]); 
  $Address = test_input($_POST["address"]);
  $contact_num = test_input($_POST["contact"]);
  $email = test_input($_POST["email"]);
  $gender = test_input($_POST["gender"]); 
}
  // if(empty($fname) && empty($lname) && empty($gender) ){
  //   echo("you need to fill all the input");
  //   return;
  // }



  

 
//   echo $fname."<br>";
//   echo $lname."<br>";
//   echo $age."<br>";
//   echo $citizen."<br>";
//   echo $Address."<br>";
//   echo $contact_num."<br>";
//   echo $email."<br>";
//   echo $gender."<br>";
// }
function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Identity Card</title>

  <style>
    
    .cv-container{
      width:50%;
      border: 2px solid black;
      border-radius: 10px;
      font-family: Arial;
      height:65vh;
      margin: 100px auto;
      padding-bottom: 20px;
      
    }
    .upward{
      width: 100%;
      height : 20vh;
      background-color : rgb(8, 23, 59);
      border-top-left-radius: 8px;  
      border-top-right-radius: 8px; 
      display: flex;
    }
    .upward img{
     height: 12vh;
    margin: 20px;
    margin-bottom: 0px;
    }
   .upward h2{
      font-size: 15px;
      color: rgb(197, 5, 5);
      margin-left: 25px;
      margin-top: 0px;
      font-weight: bold;
      font-family: cursive;
     
    }
    .photo img{
      width: 150px;
      height: 150px;
      object-fit: cover;
      border-radius: 10px;
      border: 2px solid #444;
    }
    .Uni_name{
      font-size: 24px;
      color: rgb(132, 255, 243);
      width: 100%;
      margin: 60px;
      margin-top: 0px;
      font-weight: bold;
     line-height: 0.6;
    }
     .Uni_name p {
      color: rgb(220, 220, 220);
      font-size: 18px;
      margin-left: 25px;
      font-family: cursive;
     }
     .lines{
      width: 100%;
      background-color: white;
      height: 2px;
     }
     .line{
      width: 100%;
      height: 30px;
      background-color: rgb(84, 45, 45);
     }
     .line_div h2{
      color: rgb(239, 238, 238);
      font-size: 25px;
      margin: auto;
      text-align: center;
      font-weight: bold;
     }
  .details{
    background: linear-gradient(to bottom, #0d153f, #a2dff7);
    width: 100%;
    height: 43.1vh;
    border-bottom-left-radius: 8px;
    border-bottom-right-radius: 8px;
   
   
  }
  .detail_div{
    display: flex;
  }
  .details img{
    width: 70%;
    height: 25vh;
    border-radius: 0px;
   margin: 30px;
   margin-bottom: 0px;
    border: 2.4px solid black;
  }
  .info{
   width: 50%;
  margin-top: 12px;
  color: rgb(242, 242, 242);
  font-size: 20px;
  font-weight: bold;
  line-height: 0.7;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }
  .last_div{
    line-height: 0.1;
    margin-left: 40px;
  }
.last_div img{
 height: 8vh;
 width:18%;
 margin: 0px;
border: none;
}
.last_div p {
  margin: 0px;
  font-size: 15px;
}
  </style>
</head>
<body>

<div class="container">
  <div class="cv-container">
    <div class="upward">
      <div class="logo">
        <img src="img/american-flag-us-flag-usa-flag-format-free-png-removebg-preview.png" alt="flag">
        <h2>ESTD:1989</h2>
      </div>
      <div class="Uni_name">
        <h1>University of Chicago</h1>
        <p>5801 South Ellis Avenue, Chicago, IL 60637, USA</p>
      </div>
    </div>
    <div class="line_div">
    <div class="lines"></div>
    <div class="line">
      <h2>STUDENT IDENTITY CARD</h2>
    </div>
    <div class="lines"></div>
    </div>
    <div class="details">
      <div class="detail_div">
        <div class="photo">
      <img src="<?php echo $target_file; ?>" alt="Profile Image">
    </div>
    <div class="info">
    <p>Name :<?php echo " " . $fname . "  " . $lname; ?></p>
    <p>Email : <?php echo  " " . $email ?></p>
    <p>Contact :  <?php echo  " " . $contact_num; ?></p>
    <p>Age : <?php echo " " . $age; ?> </p>
    <p>Address :  <?php echo " " . $Address; ?></p>
    <p>Citizenship : <?php echo " " . $citizen; ?></p>
    </div>
      </div>
  <div class="last_div">
      <img src="img/OIP-removebg-preview.png" alt="sign">
      <p>Principal Signature</p>
    </div>
    </div>
  </div>
</div>

</body>
</html>

