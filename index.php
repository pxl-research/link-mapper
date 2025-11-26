<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PXL Link Mapping</title>

    <!-- https://milligram.io/ -->
    <link rel="stylesheet" href="//fonts.googleapis.com/css?family=Roboto:300,300italic,700,700italic">
    <link rel="stylesheet" href="//cdn.rawgit.com/necolas/normalize.css/master/normalize.css">
    <link rel="stylesheet" href="//cdn.rawgit.com/milligram/milligram/master/dist/milligram.min.css">

    <style>
        body {
            margin: 20px;
        }

        .content {
            width: 500px;
            margin: auto;
        }

        .highlight {
            color: darkorchid;
        }

        .subset {
            margin-bottom: 30px;
        }
    </style>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.0.8/css/all.css" integrity="sha384-3AB7yXWz4OeoZcPbieVW64vVXEwADiYyAEhwilzWsLw+9FgqpyjjStpPnpBO8o8S" crossorigin="anonymous">
</head>
<body>
<div class="content">
    <?php
    /**
     * Created by PhpStorm.
     * User: stilkin
     * Date: 2/22/18
     * Time: 16:21
     */

    require_once('./db/Dal.php');
    require_once('./db/DaoBase.php');
    require_once('./constants.php');

    $request = explode('/', trim($_SERVER['PATH_INFO'], '/'));

    $paramCount = count($request);

    if ($paramCount < 1) {
        // TODO: list url's ?
        die();
    }

    // at least 1 parameter
    $name = $request[0];

    // get from db
    $dal = new Dal();
    $whereArgs = array(Tables::NAME => base64_encode($name));
    $result = $dal->get(Menu::class, Tables::T_MENUS, null, $whereArgs);

    if (!isset($result) || count($result) < 1) {
        // no result -> save and redirect to edit mode

        $menu = new Menu();
        $menu->{Tables::ID} = uniqid('', true);
        $menu->{Tables::NAME} = $name;
        $result = $dal->add(Tables::T_MENUS, $menu);

        if ($result >= 1) {
            $edit_uri = BASE_URL . $name . '/' . EDIT;
            header('Location: ' . $edit_uri);
            exit();
        } else {
            echo 'Could not store menu: ' . $dal->getError();
        }
    } elseif (isset($result) && count($result) > 0) {
        // an entry exists -> get link list
        $id = $result[0]->{Tables::ID};
        $whereArgs = array(Tables::MENU_ID => base64_encode($id));
        $result = $dal->get(Link::class, Tables::T_MENU_LINKS, null, $whereArgs);

        $linksets = $result;
    }

    //print_r($linksets); // debug

    if ($paramCount > 1) {
        $operator = $request[1];

        // execute operation on link list

        if (EDIT === $operator) { // EDIT
            // allow edit of qr mapping through db
            include_once('editform.php');
        }
    } else { // display info
        $categories = $dal->get(Category::class, Tables::T_CATEGORIES);
        $catMap = array();
        foreach ($categories as $category) {
            $catMap[$category->{Tables::ID}] = $category;
        }

        echo '<ul>' . PHP_EOL;
        for ($l = 0; $l < count($linksets); $l++) {
            if (isset($linksets[$l])) {
                $link = $linksets[$l];

                $html = '<li>';
                $html .= '<a href="' . $link->{Tables::LINK_URI} . '">';

                // TODO: add category icon
                $cat_id = $link->{Tables::CATEGORY_ID};
                if (isset($cat_id) && !empty($cat_id)) {
                    $category = $catMap[$cat_id];
                    $catName = $category->{Tables::NAME};
                    $catIcon = $category->{Tables::ICON};
                    if (!empty($catName)) {
                        $html .= ' <i class="'. $catIcon .'" title="' . $catName . '">&nbsp;</i>';
                    }
                }

                $title = $link->{Tables::TITLE};
                if (!empty($title)) {
                    $html .= $link->{Tables::TITLE};
                } else {
                    $html .= $link->{Tables::LINK_URI};
                }

                $html .= '</a>';
                $html .= '</li>';

                echo $html;
            } else {
                echo 'nope';
            }
        }
        echo '</ul>' . PHP_EOL;

    }

    // TODO: store user type (for display) in session/cookie?
    ?>
</div>
</body>
</html>
