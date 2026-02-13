<?php

session_start();
session_destroy();
setcookie('emailcookie','',time()-86400);
                    setcookie('passwordcookie','',time()-86400);
header('location:admin_login.php');
