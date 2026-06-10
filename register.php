<?php 
print '
<h1>Registration</h1>
<div id="register">';

if (!isset($_POST['_action_']) || $_POST['_action_'] == FALSE) {
    print '
    <form action="" id="registration_form" name="registration_form" method="POST">
        <input type="hidden" id="_action_" name="_action_" value="TRUE">
        
        <label for="fname">Firstname *</label>
        <input type="text" id="fname" name="firstname" placeholder="Firstname.." required>

        <label for="lname">Lastname *</label>
        <input type="text" id="lname" name="lastname" placeholder="Lastname.." required>
            
        <label for="email">E-mail *</label>
        <input type="email" id="email" name="email" placeholder="E-mail.." required>
        
        <label for="username">Username:* <small>(Username must have min 5 and max 10 char)</small></label>
        <input type="text" id="username" name="username" pattern=".{5,10}" placeholder="Username.." required><br>
                                
        <label for="password">Password:* <small>(Password must have min 4 char)</small></label>
        <input type="password" id="password" name="password" placeholder="Password.." pattern=".{4,}" required>
        
        <label for="country">Country:</label>
        <select name="country" id="country">
            <option value="">Country</option>';
            
            $query  = "SELECT * FROM countries";
            $result = $MySQL->query($query);
            while($row = $result->fetch_assoc()) {
                print '<option value="' . $row['country_code'] . '">' . $row['country_name'] . '</option>';
            }
        print '
        </select>
        <input type="submit" value="Registration">
    </form>';
} else if ($_POST['_action_'] == TRUE) {
    $query = "SELECT * FROM users WHERE email = ? OR username = ?";
    $stmt = $MySQL->prepare($query);
    $stmt->bind_param("ss", $_POST['email'], $_POST['username']);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if (!$row) {
        $pass_hash = password_hash($_POST['password'], PASSWORD_DEFAULT, ['cost' => 12]);

        $query = "INSERT INTO users (firstname, lastname, email, username, password, country, role) VALUES (?, ?, ?, ?, ?, ?, 'user')";
        $stmt = $MySQL->prepare($query);
        $stmt->bind_param("ssssss", $_POST['firstname'], $_POST['lastname'], $_POST['email'], $_POST['username'], $pass_hash, $_POST['country']);
        $stmt->execute();

        echo '<p>' . ucfirst(strtolower($_POST['firstname'])) . ' ' .  ucfirst(strtolower($_POST['lastname'])) . ', thank you for registration </p>
        <hr>';
    } else {
        echo '<p>User with this email or username already exists!</p>';
    }
}
print '
</div>';
?>
