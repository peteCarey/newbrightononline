<?php
session_start();

// Prevent the browser from caching this protected page
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['user_id'])) {
    header("Location: /newbrightononline/login_register/login.php");
    exit;
}
?>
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
    <div class="container-fluid bg-grey">
	   <div class="col-sm-8 col-sm-offset-2">
   			<table class="table table-bordered" >
                <h1>Welcome! You are logged in.</h1>
                <a href="/newbrightononline/login_register/logout.php">Logout</a>
    			<thead>
      				<tr	><th><h2>Contact Us</h2></th><th></th></tr>
     			</thead>
     			<tbody>
                <form role="form" name="contactform" method="post" action="send_form_email_bs.php">
       				<tr>
         				<div class="form-group">
           					<td><label for="name" class="col-sm-6 control-label">Please enter your name:</label></td>
          						<div class="col-sm-10">         							           							  																									<td><input type="name" class="form-control" id="name" name="name" placeholder="Enter name"></td>
           						</div>
         				</div>        
       				</tr>       
              		<tr>
         			<div class="form-group">
           				<td><label for="email" class="col-sm-6 control-label">Please enter your email address:</label></td>
          				<div class="col-sm-10">
           					<td><input type="email" class="form-control" id="email" name ="email" placeholder="Enter email"></td>
           				</div>
         			</div>        
       				</tr>
               	 	<tr>
         				<div class="form-group">
           				<td><label for="subject" class="col-sm-6 control-label">Subject</label></td>
           					<div class="col-sm-10">
           						<td><input type="subject" class="form-control" id="subject" name ="subject" placeholder="Subject"></td>           				</div>
         				</div>        
       				</tr>  
                	<tr>
                		<div class="form-group">
                   			<td><label for="Comments" class="col-sm-2 control-label">Comments</label></td>
                   			<div class="col-sm-10">
                   				<td><textarea class="form-control" rows="5" name="comments" id="comments" placeholder="Comments">
                                </textarea></td>
                        	</div>
                 		</div>        
       				</tr>
              		<tr class="hide">
               			<div class="form-group">
               				<td><label for="question" class="col-sm-2 control-label">What is four plus three</label></td>
                    			<div class="col-sm-10">
                   					<td><input type="question" class="form-control" id="spam" name ="spam"></td>
                 				</div>
               			</div>               
               		</tr>      
      				<tr>      
       					<div class="form-group"><td><div class="col-sm-10"></div></td>
							<td><div class="col-sm-2 col-sm-offset-2">
								<input id="submit" name="submit" type="submit" value="Submit Your Comments" class="btn btn-primary">																
                      			</div>
                        	</td>
						</div>
      				</tr>  
                	<tr>      
                		<div class="form-group"><td><div class="col-sm-10"></div></td>
                    		<td><div class="col-sm-2 col-sm-offset-2">
                     			<button name="reset" type="reset" class="btn btn-default"  onClick="reset(); return false;">Reset</button>				
                            	</div>
                             </td>        
                    	</div>
                	</tr>
                    </form>
     			</tbody>
   			</table>
		
        </hr>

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
