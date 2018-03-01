<?php
/**
 * Created by PhpStorm.
 * User: stilkin
 * Date: 30/10/17
 * Time: 14:41
 */

class DBConnectionProvider
{
    private static $servername = "localhost";
    private static $username = "stilkin_linksCR";
    private static $password = "hSwGINPwA59&8xC&V&y6CD";
    private static $databasename = "stilkin_links";
    private static $charset = "utf8";

    private $connect_error;

    public function getConnection()
    {
        $conn = new mysqli(DBConnectionProvider::$servername, DBConnectionProvider::$username, DBConnectionProvider::$password, DBConnectionProvider::$databasename);

        if ($conn->connect_error) {
            $this->connect_error = $conn->connect_error;
        }

        $conn->set_charset(DBConnectionProvider::$charset);

        return $conn;
    }

    public function getError()
    {
        return $this->connect_error;
    }

}