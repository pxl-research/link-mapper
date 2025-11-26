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

if (isset($_REQUEST[LINKS]) && isset($_REQUEST[LINK_IDS]) && isset($_REQUEST[TITLES]) && isset($_REQUEST[Tables::MENU_ID])) {
    $dal = new Dal();

    $menu_id = $_REQUEST[Tables::MENU_ID];
    $links = $_REQUEST[LINKS];
    $ids = $_REQUEST[LINK_IDS];
    $titles = $_REQUEST[TITLES];
    $categories = $_REQUEST[CATEGORIES];
    $count = 0;

    print_r($_REQUEST);

    for ($l = 0; $l < count($links); $l++) {
        if (isset($links[$l]) && !empty($links[$l])) {
            $link = new Link();

            if(isset($ids[$l]) && !empty($ids[$l])) {
                $link->{Tables::ID} = $ids[$l]; // use existing id
            } else {
                $link->{Tables::ID} = uniqid('', true); // generate new id
            }

            if(isset($titles[$l]) && !empty($titles[$l])) {
                $link->{Tables::TITLE} = $titles[$l];
            }

            if(isset($categories[$l]) && !empty($categories[$l])) {
                $link->{Tables::CATEGORY_ID} = $categories[$l];
            }

            $link->{Tables::MENU_ID} = $menu_id;
            $link->{Tables::LINK_URI} = $links[$l];
            $result = $dal->add(Tables::T_MENU_LINKS, $link);

            if ($result >= 1) {
                $count++;
            }
        }
    }

    if ($count > 0) {
        // TODO: show user feedback?
        // redirect to display mode
        $display_uri = BASE_URL . $_REQUEST[Tables::NAME];
        header('Location: ' . $display_uri);
        exit();
    } else {
        echo 'Could not store mappings: ' . $dal->getError();
    }
} else {
    echo 'Cannot save links, missing parameters...';
}

