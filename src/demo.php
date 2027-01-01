<?php

include_once "./classes/Category.php";

$el_category_1 = new Category(1, "Category Name 1", "Category Description 1");

$el_category_1 -> setName("Test Tested 2");

echo $el_category_1 -> getName();