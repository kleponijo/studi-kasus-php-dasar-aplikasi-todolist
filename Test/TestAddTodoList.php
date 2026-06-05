<?php

require_once "BusinessLogic/AddTodoList.php";
require_once "Model/TodoList.php";

addTodoList("Nadif");
addTodoList("Zidan");
addTodoList("Tazaka");

var_dump($todoList);
