<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit link Mapping</title>
    <link rel="stylesheet" href="//fonts.googleapis.com/css?family=Roboto:300,300italic,700,700italic">
    <link rel="stylesheet" href="//cdn.rawgit.com/necolas/normalize.css/master/normalize.css">
    <link rel="stylesheet" href="//cdn.rawgit.com/milligram/milligram/master/dist/milligram.min.css">

    <style>
        body {
            margin: 20px;
        }

        div {
            margin-bottom: 30px;
        }

        .blue {
            color: lightblue;
        }
    </style>
</head>
<body>
<h3>Edit link list for url: <span class="blue"><?php echo $name; ?></span></h3>
<form name="edit" method="post" action="https://y.pxl.be/linkm/storelinks.php">
    <?php
    $count = 5;
    if (isset($linksets)) {
        $count += count($linksets);
    }

    for ($i = 0; $i < $count; $i++) {
        $html = '<div>';

        // title input
        $label = '<label for="title">Title ' . ($i+1) . '</label>';
        $input = '<input type="text" name="titles[]" ';
        if(isset($linksets) && isset($linksets[$i])){
            $input .= 'value="' . $linksets[$i]->{Tables::TITLE} . '" ';
        }
        $input .= '/>';

        $html .= $label . PHP_EOL;
        $html .= $input . PHP_EOL;

        // url input
        $label = '<label for="target_uri">Link ' . ($i+1) . '</label>';
        $input = '<input type="url" name="links[]" ';
        if(isset($linksets) && isset($linksets[$i])){
            $input .= 'value="' . $linksets[$i]->{Tables::LINK_URI} . '" ';
        }
        $input .= '/>';

        $html .= $label . PHP_EOL;
        $html .= $input . PHP_EOL;

        // id hidden input
        $hidden = '<input type="hidden" name="ids[]" ';
        if(isset($linksets) && isset($linksets[$i])){
            $hidden .= 'value="' . $linksets[$i]->{Tables::ID} . '" ';
        }
        $hidden .= '/>';
        $html .= $hidden . PHP_EOL;

        $html .= '</div>';
        echo $html;
    }
    ?>
    <input type="hidden" name="menu_id" value="<?php echo $id; ?>"/>
    <input type="hidden" name="name" value="<?php echo $name; ?>"/>
    <input type="submit" name="submit" value="Save"/>
</form>
</body>
</html>