<!DOCTYPE html>
<html>

<head>
    <title>Student Registration</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="head">
        
        
        <form action="process.php" method="POST">
        <h2>Student Registration</h2>
        
        <label>Name:</label>
        <input type="text" name="name">
        <br><br>
        
        <label>Father's name:</label>
        <input type="text" name="father">
        <br><br>
        
        <label>College name:</label>
        <input type="text" name="college">
        <br><br>
        
        <label for="branch">Branch:</label>
        
        <select name="branch">
            <option selected>CSE</option>
            <option>Mechnical</option>
            <option>Electrical</option>
            <option>Civil</option>
        </select>
        <br><br>    
        
        <label>Registration number:</label>
        <input type="number" name="regd">
        <br><br>
        
        <fieldset>
            <legend>Gender</legend>
            
            <label>
                <input type="radio" name="gender" value="female" required> Female
                <input type="radio" name="gender" value="male"> Male
            </label>
            
        </fieldset>
        
        <br>
        
        <label>Email:</label>
        <input type="text" name="email">
        <br><br>
        
        <label>Phone number:</label>
        <input type="tel" name="ph_no" maxlength="10">
        <br><br>
        
        <label>Password:</label>
        <input type="password" name="password">
        <br><br>
        
        <button type="submit">Register</button>
        
    </form>
    
</div>
    
</body>

</html>