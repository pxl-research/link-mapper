<?php
/**
 * Created by PhpStorm.
 * User: stilkin
 * Date: 30/10/17
 * Time: 16:18
 */

class Tables
{
    // table
    const T_CATEGORIES = 'categories';
    const T_MENUS = 'menus';
    const T_MENU_LINKS = 'menu_links';

    // columns in categories / menus table
    const ID = 'id';
    const NAME = 'name';
    const ICON = 'icon';

    // columns in menu_links table
    const MENU_ID = 'menu_id';
    const CATEGORY_ID = 'category_id';
    const LINK_URI = 'link';
    const TITLE = 'title';
}