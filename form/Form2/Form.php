<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
</head>
<style>
body {
  background-color: #ccc;
   font-family: Arial, Helvetica, sans-serif ;
}
.container {
  max-width: 900px;
  margin: 0 auto;
  max-height: 300px;
}
.apply_box {
  max-width: 600px;
  width: 100%;
  padding: 20px;
  background-color: white;
  margin: 0 auto;
  margin-top: 25px;
  box-shadow: 4px 3px 5px rgba(1, 1, 1, 0.1);
  border-radius: 10px;
 
}
.logo {
  display: flex;
  justify-content: space-between;
  gap: 10px;
}

.logo img {
  max-width: 280px;
  height: 120px;
}
h1{
    font-size: 30px;
    text-align: center;
    font-family: Arial, Helvetica, sans-serif ;
    margin-top: 30px;
    text-decoration: underline;
    margin-bottom: 40px;
}
.application{
    line-height: 2.2;
    
}
.name-row {
  display: flex;
  gap: 20px;
  width: 100%;
}

.name-box {
 width: 100%;
}

#fname {
    width: 100%;
   border: none;
   background-color: #dbdbdb;
   height: 30px;
}
#lname {
    width: 100%;
   border: none;
   background-color: #dbdbdb;
   height: 30px;
}
.Age_row{
  width: 100%;
}
.Age_row input{
       width: 100%;
   border: none;
   background-color: #dbdbdb;
   height: 30px;
  
}
.citizen{
  width: 100%;   
}
.citizen input,select{
        width: 100%;
   border: none;
   background-color: #dbdbdb;
   height: 30px;
}
.Address input{
          width: 100%;
   border: none;
   background-color: #dbdbdb;
   height: 30px;  
}
.contact{
    display: flex;
    gap: 20px;
    width: 100%;
}
.cont{
    width: 100%;
}
.cont input{
   width: 100%;
   border: none;
   background-color: #dbdbdb;
   height: 30px;  
}
.button_container{
    width: 100%;
   align-items: end;
   justify-content: end;
   margin-left: 400px;
   
}
.button_container button{
    width: 30%;
    height: 30px;
    border: none;
    background-color: red;
    color: white;
    border-radius: 200px;
}
.error{
  color:red;
}
 .error-border { 
  border: 2px solid red; background-color: #fff;
  }
</style>
<body>
  <?php
  $fnameErr = $lnameErr = $ageErr = $citizenErr = $AddressErr = $contact_numErr = $emailErr = $genderErr = "";
 $fname = $lname = $age = $citizen = $Address = $contact_num = $email = $gender = "";
 if($_SERVER["REQUEST_METHOD"] == "POST"){
  if(empty($_POST["fname"])){
    $fnameErr = "This field is required";
  }else{
    $fname = $_POST["fname"];
  }
  if(empty($_POST["lname"])){
    $lnameErr = "This field is required";
  }else{
    $lname = $_POST["lname"];
  }
  if(empty($_POST["age"])){
    $ageErr = "This field is required";
  }else{
    $age = $_POST["age"];
  }
  if(empty($_POST["citizen"])){
    $citizenErr = "Choose your citizenship";
  }else{
    $citizen = $_POST["citizen"];
  }
  if(empty($_POST["address"])){
    $AddressErr = "This field is required";
  }else{
    $Address = $_POST["address"];
  }
   if(empty($_POST["contact"])){
    $contact_numErr = "Please enter contact number";
  }else{
    $contact_num = $_POST["contact"];
  }
  if(empty($_POST["email"])){
   $emailErr = "Please enter email";
  }else{
    $email = $_POST["email"];
  }
  if(empty($_POST["gender"])){
    $genderErr = "Choose your gender";
  }else{
    $gender = $_POST["gender"];

  }
 
 }
  ?>


    <div class="container">
        <div class="apply_box">
            <div class="logo">
                <img src="img/World-Health-Organization-WHO-Symbol-removebg-preview.png" alt="img">
                <img src="img/american-flag-us-flag-usa-flag-format-free-png-removebg-preview.png" alt="img" style="width: 70px; height: 70px;">
                <img src="img/UN-United-Nations-Emblem-removebg-preview.png" alt="img">
            </div>
            <h1 class="Head_line">REGISTRATION FORM</h1>
            <!-- <?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?> -->
            <form action="./back.php" method="POST" enctype="multipart/form-data">
             <div class="application">
                 <div class="name-row">
                  <div class="name-box">
                    <label>First Name: <span class="error"> *</span></label><br>
                    <input type="text" name="fname" id="fname">
                    <span class="error"> <?php echo $fnameErr;?></span>
                  </div>
                  <div class="name-box">
                     <label>Last Name:<span class="error"> *</span></label><br>
                     <input type="text" name="lname" id="lname">
                     <span class="error"> <?php echo $lnameErr;?></span>
                  </div>
                  </div>
                  <div class="Age_row">
                        Age: <span class="error"> *</span> <br>
                        <input type="number" name="age"><br>
                        <span class="error"><?php echo $ageErr;?></span>
                    </div>
                      <div class="citizen">
                      Citizenship:<span class="error"> *</span> <br>
                         <select id="citizen" name="citizen">
                            <option value="">Choose</option>
                            <option value="japanese">Japanese</option>
                            <option value="american">American</option>
                            <option value="nepalese">Nepalese</option>
                            <option value="indian">Indian</option>
                         </select><br>
                         <span class="error"> <?php echo $citizenErr;?></span>
                      </div>
                  </div>
                  <div class="Address" >
                      Address:<span class="error"> *</span> <br>
                      <input type="text" name="address"><br>
                      <span class="error"><?php echo $AddressErr;?></span>
                  </div>
                  <div class="contact">
                    <div class="cont">
                        Contact Number:<span class="error"> *</span> <br>
                        <input type="text" name="contact"><br>
                        <span class="error"><?php echo $contact_numErr;?></span>
                    </div>
                    <div class="cont">
                        email:<span class="error"> *</span> <br>
                        <input type="text" name="email" id=""><br>
                        <span class="error"> <?php echo $emailErr;?></span>
                    </div>
                  </div>
                  <div class=" gender">
                    Gender:<span class="error"> *</span><br>
                    <input type="radio" name="gender" value="Male" id="male">
                    <label for="male">Male</label>
                    <br>
                    <input type="radio" name="gender" value="Female" id="female">
                    <label for="female">Female</label>
                    <span class="error"> <?php echo $genderErr;?></span>
                  </div>
                  <div class="button_container">
                     <button type="submit" name="add">Register Now</button>
                  </div>
                  <div class="file">
                    <input type="file" name = "FileToUpload">
                  </div>
             </div>   
        </div>
    </div>
    </form>
</body>
</html>
