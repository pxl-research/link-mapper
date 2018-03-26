<h3>Edit link list for url: <span class="highlight"><?php echo $name; ?></span></h3>
<fieldset>
    <form name="edit" method="post" action="https://y.pxl.be/linkm/storelinks.php">
        <?php

        $categories = array();
        if (!isset($dal) || $dal === null) {
            $dal = new Dal();
        }
        $categories = $dal->get(Category::class, Tables::T_CATEGORIES);

        $count = 5;
        if (isset($linksets)) {
            $count += count($linksets);
        }

        for ($i = 0; $i < $count; $i++) {
            $html = '<div class="subset">';

            // title input
            $label = '<label for="title">Title ' . ($i + 1) . '</label>';
            $input = '<input type="text" id="title" name="titles[]" ';
            if (isset($linksets) && isset($linksets[$i])) {
                $input .= 'value="' . $linksets[$i]->{Tables::TITLE} . '" ';
            }
            $input .= '/>';

            $html .= $label . PHP_EOL;
            $html .= $input . PHP_EOL;

            // url input
            $label = '<label for="target_uri">Link ' . ($i + 1) . '</label>';
            $input = '<input type="url" id="target_uri" name="links[]" ';
            if (isset($linksets) && isset($linksets[$i])) {
                $input .= 'value="' . $linksets[$i]->{Tables::LINK_URI} . '" ';
            }
            $input .= '/>';

            $html .= $label . PHP_EOL;
            $html .= $input . PHP_EOL;

            if (count($categories) > 0) {
                $label = '<label for="category">Category of ' . ($i + 1) . '</label>';
                $input = '<select name="categories[]" id="category">';
                foreach ($categories as $category) {
                    $input .= '<option value="' . $category->{Tables::ID} . '" ';
                    if (isset($linksets) && isset($linksets[$i]) && $linksets[$i]->{Tables::CATEGORY_ID} === $category->{Tables::ID}) {
                        $input .= 'selected="selected" ';
                    }
                    $input .= '">' . $category->{Tables::NAME};
                    $input .= '</option>';
                }
                $input .= '</select>';

                $html .= $label . PHP_EOL;
                $html .= $input . PHP_EOL;
            }

            // id hidden input
            $hidden = '<input type="hidden" name="ids[]" ';
            if (isset($linksets) && isset($linksets[$i])) {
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
</fieldset>
</form>