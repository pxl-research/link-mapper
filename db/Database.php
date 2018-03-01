<?php
/**
 * Created by PhpStorm.
 * User: stilkin
 * Date: 30/10/17
 * Time: 14:52
 */

require_once(__DIR__ . '/DBConnectionProvider.php');

class Database
{
    private $db_conn;

    public function __construct()
    {
        $connection_provider = new DBConnectionProvider();
        $this->db_conn = $connection_provider->getConnection();
    }

    public function insert($table, $assoc)
    {
        $sql = 'INSERT INTO ' . $table;

        $cols = ' (';
        $values = ' VALUES (';
        $update = '';
        foreach ($assoc as $column => $value) {
            if ($value) {
                $cols .= $column . ', '; // for column list // TODO: escape?
                $values .= "'" . $value . "', "; // for insert statement // TODO: escape?
                $update .= $column . ' = VALUES(' . $column . '), '; // for update statement
            }
        }
        $cols = rtrim($cols, ', ') . ')';
        $values = rtrim($values, ', ') . ')';
        $update = rtrim($update, ', ');

        $sql .= $cols . $values;

        $sql .= ' ON DUPLICATE KEY UPDATE ';
        $sql .= $update;

//        echo $sql;
        $result = $this->db_conn->query($sql);

        $id = -1; // error
        if ($result > 0) {
            $id = $this->db_conn->insert_id;
        }
        return $id;
    }

    public function get($table, $columns, $where)
    {
        $sql = 'SELECT ';

        if (isset($columns)) {
            $select = '';
            foreach ($columns as $column) {
                $select .= $column . ', ';
            }

            $select = rtrim($select, ', ');
            $sql .= $select;
        } else {
            $sql .= '*';
        }

        $sql .= ' FROM ' . $table;

        if (isset($where)) {
            $clause = ' WHERE ';
            foreach ($where as $column => $value) {
                $clause .= $column . "='" . $value . "' AND "; // TODO: escape?
            }
            $clause = rtrim($clause, 'AND ');

            $sql .= $clause;
        }

        $result = $this->db_conn->query($sql);

        $data = array();
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    public function getError()
    {
        return mysqli_error($this->db_conn);
    }

}