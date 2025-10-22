<?php  

include 'components/connect.php';

if(isset($_COOKIE['user_id'])){
   $user_id = $_COOKIE['user_id'];
}else{
   $user_id = '';
}

if(isset($_POST['send'])){

   $msg_id = create_unique_id();
   $name = $_POST['name'];
   $name = filter_var($name, FILTER_SANITIZE_STRING);
   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $number = $_POST['number'];
   $number = filter_var($number, FILTER_SANITIZE_STRING);
   $message = $_POST['message'];
   $message = filter_var($message, FILTER_SANITIZE_STRING);

   $verify_contact = $conn->prepare("SELECT * FROM `messages` WHERE name = ? AND email = ? AND number = ? AND message = ?");
   $verify_contact->execute([$name, $email, $number, $message]);

   if($verify_contact->rowCount() > 0){
      $warning_msg[] = 'message sent already!';
   }else{
      $send_message = $conn->prepare("INSERT INTO `messages`(id, name, email, number, message) VALUES(?,?,?,?,?)");
      $send_message->execute([$msg_id, $name, $email, $number, $message]);
      $success_msg[] = 'message send successfully!';
   }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Contact Us</title>

   <!-- font awesome cdn link  -->
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php include 'components/user_header.php'; ?>

<!-- contact section starts  -->

<section class="contact">

   <div class="row">
      <div class="image">
         <img src="images/contact-img.svg" alt="">
      </div>
      <form action="" method="post">
         <h3>Get in touch!</h3>
         <input type="text" name="name" required maxlength="50" placeholder="enter your name" class="box">
         <input type="email" name="email" required maxlength="50" placeholder="enter your email" class="box">
         <input type="number" name="number" required maxlength="11" max="9999999999" min="0" placeholder="enter your number" class="box">
         <textarea name="message" placeholder="enter your message" required maxlength="1000" cols="30" rows="10" class="box"></textarea>
         <input type="submit" value="send message" name="send" class="btn">
      </form>
   </div>

</section>

<!-- contact section ends -->

<!-- faq section starts  -->

<section class="faq" id="faq">

   <h1 class="heading">FAQ</h1>

   <div class="box-container">

      <div class="box active">
         <h3><span>What is the Service of HomeWorld?</span><i class="fas fa-angle-down"></i></h3>
         <p>HomeWorld provides service to clients who are looking for easy eay to find properties to buy or rent parallelly enabling the opportunity for the users to post properties for sale. HomeWorlds acts as a bridge among the users and real estate agencies</p>
      </div>

      <div class="box active">
         <h3><span>Why HomeWorld offers the best Experience?</span><i class="fas fa-angle-down"></i></h3>
         <p>HomeWorld offers a wide range of properties from trusted real estate management corporations and provides unparalleled tranparency</p>
      </div>

      <div class="box">
         <h3><span>How to find desired accurate properties?</span><i class="fas fa-angle-down"></i></h3>
         <p>Various types of properties are listed in HomeWorld and users can find properties based on their requirments by using our search option</p>
      </div>

      <div class="box">
         <h3><span>How to make a reservation?</span><i class="fas fa-angle-down"></i></h3>
         <p>All you need is a valid account with a valid gmail, password and username to get accecc to the reservation system</p>
      </div>

      <div class="box">
         <h3><span>Is the service free of charge?</span><i class="fas fa-angle-down"></i></h3>
         <p>HomeWorld is completely free for the people who are looking for properties and need a trusted platform</p>
      </div>

      <div class="box">
         <h3><span>Who can list their properties in HomeWorld?</span><i class="fas fa-angle-down"></i></h3>
         <p>Real Estate Agencies or any user can register and advertise their property offerings in accordance with our terms and services</p>
      </div>

   </div>

</section>

<!-- faq section ends -->










<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

<?php include 'components/footer.php'; ?>

<!-- custom js file link  -->
<script src="js/script.js"></script>

<?php include 'components/message.php'; ?>

</body>
</html>