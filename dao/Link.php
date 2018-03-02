<?php
/**
 * Created by PhpStorm.
 * User: stilkin
 * Date: 2/22/18
 * Time: 16:47
 */

class Link extends DaoBase
{
    public function __construct()
    {
        array_push($this->low_enc, Tables::ID, Tables::MENU_ID, Tables::CATEGORY_ID);
        array_push($this->high_enc, Tables::LINK_URI, Tables::TITLE);
    }
}