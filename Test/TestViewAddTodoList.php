<?php

require_once "View/ViewAddTodoList.php";
require_once "BusinessLogic/ShowTodoList.php";
require_once "BusinessLogic/AddTodoList.php";

addTodoList("Nadif");
addTodoList("Zidan");
addTodoList("Tazaka");

viewAddTodoList();

showTodoList();

viewAddTodoList();

showTodoList();
