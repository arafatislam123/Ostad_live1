<?php

class UserSaver {
    private $username;
    private $email;

    
    public function __construct($username, $email) {
        $this->username = $username;
        $this->email = $email;
    }

   
    public function save() {
        $filename = "users.txt";
        $line = $this->username . " - " . $this->email . PHP_EOL;

        try {
           
            $file = @fopen($filename, "a");

            if (!$file) {
             
                throw new Exception("Error: File not accessible");
            }

           
            fwrite($file, $line);
            fclose($file);
        } catch (Exception $e) {
            
            echo $e->getMessage();
        }
    }
}


$user2 = new UserSaver("sara", "sara@example.com");
$user2->save();

?>
