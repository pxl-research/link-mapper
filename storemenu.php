<?php
/**
 * Created by PhpStorm.
 * User: stilkin
 * Date: 2/15/18
 * Time: 15:28
 */

require_once('./db/Dal.php');
require_once('./dao/Tables.php');
require_once('./constants.php');

if (isset($_REQUEST[Tables::NAME])) {
    // TODO: input checking
    $dal = new Dal();
    $menu = new Menu();
    $menu->{Tables::NAME} = $_REQUEST[Tables::NAME];
    $result = $dal->add(Tables::T_MENUS, $menu);

    if ($result >= 1) {
        // TODO: show user feedback
        // redirect to same page
        $menu_uri = BASE_URL . $_REQUEST[Tables::NAME]; // surplace
        header('Location: ' . $menu_uri);
        exit();
    } else {
        echo 'Could not store menu: ' . $dal->getError();
    }
} else {
    echo 'Cannot save menu link, missing parameters...';
}

