<?php 
	print '
	<h1>Contact</h1>
  <div id="contact">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d10641.575097940695!2d11.557356062197496!3d48.17976405861278!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x479e7680865cf475%3A0xde9a49c9837ff33!2sBMW-ov%20toranj!5e0!3m2!1shr!2shr!4v1736612060361!5m2!1shr!2shr" width="100%" height="400" frameborder="0" style="border:0" allowfullscreen></iframe>
    <form action="" id="contact_form" name="contact_form" method="POST">
      
      <label for="fname">Firstname</label>
      <input type="text" id="fname" name="firstname" placeholder="Firstname..">

      <label for="lname">Lastname</label>
      <input type="text" id="lname" name="lastname" placeholder="Lastname..">
      
      <label for="lname">E-mail</label>
      <input type="email" id="email" name="email" placeholder="E-mail..">

      <label for="country">Country *</label>
      <select name="country" id="country">
				<option value="">Country</option>';
				
				$query  = "SELECT * FROM countries";
				$result = @mysqli_query($MySQL, $query);
				while($row = @mysqli_fetch_array($result)) {
					print '<option value="' . $row['country_code'] . '">' . $row['country_name'] . '</option>';
				}
			print '
			</select>
            
			<label for="subject">Subject</label>
			<textarea id="subject" name="subject" placeholder="Write something.." style="height:200px"></textarea>
    
      <div><input type="submit" value="Send"></div>
    </form>
  </div>';
?>