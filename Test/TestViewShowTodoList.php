<?php

require_once "View/ViewShowTodoList.php";
require_once "BusinessLogic/AddTodoList.php";

addTodoList("Nadif");
addTodoList("Zidan");
addTodoList("Tazaka");
addTodoList("Programmer");
addTodoList("TKK Polije");

viewShowTodoList();
