<?php

class CategoryController
{
    function categoryManage()
    {
        require_once("views/categories/categories_manage.php");
    }

    function createCategory() {
        require_once("views/categories/create.php");
    }
}
