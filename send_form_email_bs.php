<!DOCTYPE html>
<html lang="en">
<head>
  <title>New Brighton Online</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css?family=Montserrat" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Lato" rel="stylesheet" type="text/css">
  <link rel="stylesheet" href="styles.css" />
  <link rel="stylesheet" href="navstyles.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
</head>
<body id="myPage" data-spy="scroll" data-target=".navbar" data-offset="60">

 <nav id="nav"></nav>

<div class="jumbotron text-center">
  <h1>Contact Us</h1> 
</div>
<!-- Container (About Section) -->

<?php

if(isset($_POST['email'])) {
 
    // echo "test contact form script";      
 
    // EDIT THE 2 LINES BELOW AS REQUIRED
 
    $email_to = "pete.carey@yahoo.co.uk";
 
    $email_subject = "New Brighton Online - Message";
 
     
 
     
 
    function died($error) {
 
        // error code goes here
 
        echo "We are very sorry, but there were error(s) found with the form you submitted. ";
 
        echo "These errors appear below.<br /><br />";
 
        echo $error."<br /><br />";
 
        echo "Please go back and fix these errors.<br /><br />";
 
        die();
 
    }
 
     
 
    // validation expected data exists
 
    if(!isset($_POST['name']) ||
 
        !isset($_POST['email']) ||
 
        !isset($_POST['subject']) ||
 
        !isset($_POST['comments'])) {
 
        died('We are sorry, but there appears to be a problem with the form you submitted.');       
 
    }
 
     
 
    $name = $_POST['name']; // required
 
    $email_from = $_POST['email']; // required
 
    $subject = $_POST['subject']; // not required
 
    $comments = $_POST['comments']; // required
 
     
 
    $error_message = "";
 
    $email_exp = '/^[A-Za-z0-9._%-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,4}$/';
 
  if(!preg_match($email_exp,$email_from)) {
 
    $error_message .= 'The Email Address you entered does not appear to be valid.<br />';
 
  }
 
    $string_exp = "/^[A-Za-z .'-]+$/";
 
  if(!preg_match($string_exp,$name)) {
 
    $error_message .= 'The Name you entered does not appear to be valid.<br />';
 
  }
 
  if(strlen($comments) < 2) {
 
    $error_message .= 'The Comments you entered do not appear to be valid.<br />';
 
  }
 
  if(strlen($error_message) > 0) {
 
    died($error_message);
 
  }
//honeypot message 12/02/16      
  $spa = $_POST["spam"];
if (!empty($spa) && !($spa == "7" || strtolower($spa) == "seven")) {
    echo "You failed the bot test!";
    exit ();
}    
    $email_message = "Form details below.\n\n";
 

  

 
    function clean_string($string) {
 
      $bad = array("content-type","bcc:","to:","cc:","href");
 
      return str_replace($bad,"",$string);
 
    }
 
     
 
    $email_message .= "Name: ".clean_string($name)."\n";
 
    $email_message .= "Email: ".clean_string($email_from)."\n";
 
    $email_message .= "Subject: ".clean_string($subject)."\n";
 
    $email_message .= "Comments: ".clean_string($comments)."\n";
	     
 
// create email headers
 
$headers = 'From: '.$email_from."\r\n".
 
'Reply-To: '.$email_from."\r\n" .
 
'X-Mailer: PHP/' . phpversion();

//ini_set('sendmail_from', 'newbrightononline@hotmail.com'); 
//ini_set('sendmail_from', 'newbrightononline@gmail.com'); 
ini_set('sendmail_from', 'pete.carey@yahoo.co.uk'); 
// @mail($email_to, $email_subject, $email_message, $headers);  
mail($email_to, $email_subject, $email_message, $headers);  
 
?>
  
<!--  success html here -->
<article class="container-fluid">
  <div class="row">
    <div class="col-sm-4"></div>
    <div class="col-sm-8">
      <p>Thank you for contacting us. We will be in touch with you very soon.</p>
    </div>
  </div>
</article>  
 
<?php
 
}
 
?>


</hr>
	  <div class="row">
  <div class="col-sm-4"></div>
  <div class="col-sm-4">
  
</div>  
<div class="row">
      <footer id="footer"></footer>
      <script>
        fetch("nav.htm")
          .then((res) => res.text())
          .then((html) => {
            document.getElementById("nav").innerHTML = html;
          });
        fetch("footer.htm")
          .then((res) => res.text())
          .then((html) => {
            document.getElementById("footer").innerHTML = html;
          })
          .catch((err) => console.error("Nav load failed:", err));
      </script>
    </div>  
  </div> 
</body>
</html>