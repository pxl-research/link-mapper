<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Categories</title>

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

    <h3>Current categories</h3>
    <?php
    /**
     * Created by PhpStorm.
     * User: stilkin
     * Date: 3/26/18
     * Time: 15:19
     */

    require_once('./constants.php');
    require_once('./db/Dal.php');
    require_once('./db/DaoBase.php');
    require_once('./dao/Tables.php');

    $dal = new Dal();
    $categories = $dal->get(Category::class, Tables::T_CATEGORIES);

    if(count($categories) < 1) {
        echo '<em>No categories found</em>';
    }

    $html = '<ul>';
    foreach ($categories as $category) {
        $name = $category->{Tables::NAME};
        $icon = $category->{Tables::ICON};
        $html .= '<li>';
        if(!empty($icon)) {
            $html .= ' <i class="'. $icon .'" title="' . $name . '">&nbsp;</i>';
        }
        $html .= $name;
        $html .= '</li>';
    }
    $html .= '</ul>';
    echo $html;
    ?>
    <h3>Add a category</h3>

    <fieldset>
        <form name="edit" method="post" action="https://y.pxl.be/linkm/storecat.php">
            <label for="name">Name</label>
            <input type="text" name="name" placeholder="Enter category here..."/>
            <label for="name">Name</label>
            <input type="text" name="icon" placeholder="Enter font-awesome icon name here..."/>
            <input type="submit" name="submit" value="Save"/>
        </form>
    </fieldset>
</div>
</body>
</html>

