<?php
/**
 * Created by PhpStorm.
 * User: stilkin
 * Date: 2/15/18
 * Time: 15:28
 */

require_once('./constants.php');
require_once('./db/Dal.php');
require_once('./db/DaoBase.php');
require_once('./dao/Tables.php');

if (isset($_REQUEST[NAME]) && !empty($_REQUEST[NAME])) {
    $dal = new Dal();

    $name = $_REQUEST[NAME];

    $category = new Category();
    $category->{Tables::ID} = uniqid('', true);
    $category->{Tables::NAME} = $name;

    if(isset($_REQUEST[ICON])) {
        $icon = $_REQUEST[ICON];
        $category->{Tables::ICON} = $icon;
    }

    // store in db
    $result = $dal->add(Tables::T_CATEGORIES, $category);

    if ($result >= 0) {
        // TODO: show user feedback?
        $display_uri = BACKEND_URL . CAT_EDIT;
        header('Location: ' . $display_uri);
        exit();
    } else {
        echo 'Could not store category: ' . $dal->getError();
    }
} else {
    echo 'Cannot save category, missing parameters...';
}

