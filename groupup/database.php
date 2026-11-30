<?php
                ini_set('display_errors', 1);
                error_reporting(E_ALL);

                // Force MySQLi to throw exceptions on any SQL error
                mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

                $db_server = "localhost";
                $db_user = "root";
                $db_pass = "";
                $db_name = "groupupdb";
                $port = 5396;
                $conn = "";

                try{
                                $conn = mysqli_connect($db_server, 
                                $db_user, 
                                $db_pass, 
                                $db_name,
                                $port);
                }catch(mysqli_sql_exception){
                                echo "could not connect";
                }

                if ($conn) {
                                
                }
?>