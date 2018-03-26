<?php
/**
 * Created by PhpStorm.
 * User: stilkin
 * Date: 30/11/17
 * Time: 13:28
 */
require_once(__DIR__ . '/Database.php');
require_once(__DIR__ . '/../autoloader.php'); // TODO: doesnt work?

class Dal
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function add($table, DaoBase $obj)
    {
        $db_obj = $obj->toArray();
        $newId = $this->db->insert($table, $db_obj);
        if ($newId < 0) {
            return false;
        } else {
            return true;
        }
    }

    public function get($type, $table, $columns = null, $where = null)
    { // TODO: get type from mapping or smth
        $db_results = $this->db->get($table, $columns, $where);
        $objects = array();
        foreach ($db_results as $db_result) {
            $obj = new $type(); // dynamic typing?
            $obj->fromEncryptedArray($db_result);
            $objects[] = $obj;
        }
        return $objects;
    }

    public function getError()
    {
        return $this->db->getError();
    }

}