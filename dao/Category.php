<?php
/**
 * Created by PhpStorm.
 * User: stilkin
 * Date: 2/22/18
 * Time: 16:46
 */

class Category extends DaoBase
{
    public function __construct()
    {
        array_push($this->low_enc, Tables::ID, Tables::ICON);
        array_push($this->high_enc, Tables::NAME);
    }
}