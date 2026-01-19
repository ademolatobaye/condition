<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORM</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id= "parent">

    <div id= "left">

    </div>

    <div id= "right">

        <div id= "divform">

        <form method="post"> <br>

        <?php
        
        error_reporting(E_ALL);
        if(isset($_REQUEST["submit"])){
            $fullname = $_REQUEST["fullname"];
            $email = $_REQUEST["email"];
            $number = $_REQUEST["number"];
            $date = $_REQUEST["date"];
            $today = date("Y-m-d");
            $age = $today - $date;
            $gender = $_REQUEST["gender"];
            $add = $_REQUEST["add"];
            $state = $_REQUEST["state"];
            $address = $add ."". $state;

            if($gender == "male"){
                echo "<script>alert(`Dear Sir $fullname, your registered email address is $email, your saved phone number is $number, you are $age years old and your home address is $address state. Thank you! `)</script>";
            } else{
                 echo "<script>alert(`Dear Ma $fullname, your registered email address is $email, your saved phone number is $number, you are $age years old and your home address is $address state. Thank you! `)</script>";
            }
        }

        ?>

            <fieldset>

        <legend>CREATE AN ACCOUNT</legend>

        <input type="text" name= "fullname" placeholder= "Enter your fullname" required id= "fullname"> <br><br>

        <input type="email" name= "email" id= "email" placeholder= "Enter your email" required> <br><br>

        <input type="number" name= "number" id= "number" placeholder= "Enter your phone number" required> <br><br>

        <input type="date" name="date" id= "date" required> <br> <br>

        <input type="radio" name="gender" id="gender" value= "male" required>MALE
        <input type="radio" name="gender" id="gender" value= "female" required>FEMALE <br><br>

        <input type="text" name="add" id= "add" placeholder= "Enter your home address" required> <br> <br>


        <select name=" state" id="state">

            <option value="">Select State</option>

            <?php
            
            $statelist = "Abia, Adamawa, Akwa-Ibom, Anambra, Bauchi, Bayelsa, Benue, Borno, Cross River, Delta, Ebonyi, Edo, Ekiti, Enugu, Gombe, Imo, Jigawa, Kaduna, Kano, Katsina, Kebbi, Kogi, Kwara, Lagos, Nasarawa, Niger, Ogun, Ondo, Osun, Oyo, Plateau, Rivers, Sokoto, Taraba, Yobe, Zamfara, Abuja";
            $arrStates = explode("," , $statelist);
            $countState = count($arrStates);
            $maincount = $countState - 1;

            for($state = 0; $state <= $maincount; $state = $state + 1){
                echo "<option value= '$arrStates[$state]''>$arrStates[$state]</option>";
            }

            ?>

        </select> <br><br>

        <button type="submit" name= "submit">Check</button>
        
        </fieldset>

        </form>


        </div>

    </div>

    </div>
    
</body>
</html>