<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit link Mapping</title>
    <style>
        body {
            background-color: darkgrey;
            color: white;
            font-family: sans-serif;
        }

        input {
            width: 20%;
        }

        label {
            display: block;
            width: 15%;
        }
    </style>
</head>
<body>
<h3>Edit mapping</h3>
<form name="edit" method="post" action="https://y.pxl.be/linkm/storelinks.php">
    <label for="local_uri">Local url name</label>
    <input type="text" name="local_uri" readonly="readonly" value="<?php echo $name; ?>"/> <br/>
    <br/>

    <?php
    $count = 10;
    if (isset($linksets)) {
        $count += count($linksets);
    }

    for ($i = 0; $i < $count; $i++) {
        $label = '<label for="target_uri">Link ' . $i . '</label>';
        $input = '<input type="text" name="links[]" ';
        if(isset($linksets) && isset($linksets[$i])){
            $input .= 'value="' . $linksets[$i]->{Tables::LINK_URI} . '" ';
        }
        $input .= '/> <br/><br/>';

        $hidden = '<input type="hidden" name="ids[]" ';
        if(isset($linksets) && isset($linksets[$i])){
            $hidden .= 'value="' . $linksets[$i]->{Tables::ID} . '" ';
        }
        $hidden .= '/>';

        echo $label . PHP_EOL;
        echo $input . PHP_EOL;
        echo $hidden . PHP_EOL;
    }
    ?>
    <input type="hidden" name="menu_id" value="<?php echo $id; ?>"/>
    <input type="hidden" name="name" value="<?php echo $name; ?>"/>
    <input type="submit" name="submit" value="Save"/>
</form>
</body>
</html>