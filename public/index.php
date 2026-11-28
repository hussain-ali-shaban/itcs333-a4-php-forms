<?php
declare(strict_types=1);

/**
 * ITCS333 A4 starter — contact form.
 * Requirements (see README rubric):
 *   - GET: render the form
 *   - POST: validate name (required, 2-60 chars), email (valid), message (required, 10-1000 chars)
 *   - invalid POST: re-render with inline errors + repopulated fields (200)
 *   - valid POST: redirect (302/303) to a success page (PRG)
 *   - escape all output with htmlspecialchars
 */

require_once __DIR__ . '/../src/validate.php';

$name='';
$email='';
$message='';
$errors = [];

  if(($_SERVER['REQUEST_METHOD']??'')==='POST'){
    $name = $_POST['name']??'';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';

      if(!validate_required($name)){
        $errors['name']='name required';
      }
      elseif(!validate_length($name,2,60)){
        $errors['name']='name shoild be between 2 and 60 char';
      }
      if(!validate_email($email)){
        $errors['email'] = 'please enter valid email';
      }
      if(!validate_required($message)){
        $errors['message']='message should be between 10  and 1000';
      }
      elseif (!validate_length($message, 10, 1000)) {
        $errors['message'] = 'Message must be between 10 and 1000 characters.';
    }
      if(empty($errors)){
        header('location: success.php' , true, 303);
        exit;
      }
  }

// TODO: implement the form handling here.
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
</head>
<body>
  <h1>Contact Us</h1>
  <!-- TODO: render the form, inline errors, and repopulated values -->
  <form method="post" action="index.php">
    <label>Name <input type="text" name="name"></label><br>
    <label>Email <input type="email" name="email"></label><br>
    <label>Message <textarea name="message"></textarea></label><br>
    <button type="submit">Send</button>
  </form>
</body>
</html>
