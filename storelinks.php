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

print_r($_REQUEST);

if (isset($_REQUEST[LINKS]) && isset($_REQUEST[Tables::MENU_ID])) {
    $dal = new Dal();

    $id = $_REQUEST[Tables::MENU_ID];
    $links = $_REQUEST[LINKS];
    $count = 0;

    for ($l = 0; $l < count($links); $l++) {
        if (isset($links[$l]) && !empty($links[$l])) {
            $link = new Link();
            $link->{Tables::MENU_ID} = $id;
            $link->{Tables::LINK_URI} = $links[$l];
            $result = $dal->add(Tables::T_MENU_LINKS, $link); // TODO: add ids for updates?

            if ($result >= 1) {
                $count++;
            }
        }
    }

    if ($count > 0) {
        // TODO: show user feedback?
        // redirect to display mode?
        $display_uri = BASE_URL . $_REQUEST[Tables::NAME];
        header('Location: ' . $display_uri);
        exit();
    } else {
        echo 'Could not store mappings: ' . $dal->getError();
    }
} else {
    echo 'Cannot save links, missing parameters...';
}

