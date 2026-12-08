<?php
// switch compares $_POST['gender'] against each case, top to bottom
switch ($_POST['gender']) {

   // Three cases "stacked" with no code between them.
   // If the value matches ANY of them, PHP falls through
   // to the same echo below. This stack is the allowlist.
   case 'male':
   case 'female':
   case 'other':
      echo "<h1>Congratulations!<br/>
           You are: ".$_POST['gender']. ".</h1>";
   break;   // stop here, don't run the default code

   // default = anything NOT listed above (the rejection path)
   default:
      // \" lets us put double quotes inside a double-quoted string
      echo "<h1><span style=\"color: red;\">WARNING:</span><br/>
           Invalid input value specified.</h1>";
   break;
}
?>