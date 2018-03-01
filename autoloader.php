<?php
/**
 * Created by PhpStorm.
 * User: stilkin
 * Date: 29/11/17
 * Time: 16:10
 */

function __autoload($class_name)
{
    require_once(__DIR__ . '/dao/' . $class_name . '.php');
}