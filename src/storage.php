<?php
function loadData(string $path):array {if(!is_file($path)||!is_readable($path))throw new RuntimeException('Файл данных отсутствует или недоступен');$data=json_decode(file_get_contents($path),true,512,JSON_THROW_ON_ERROR);if(!is_array($data)||!array_is_list($data))throw new RuntimeException('Неверная структура данных');return $data;}
function saveData(string $path,array $data):void {if(file_put_contents($path,json_encode($data,JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT|JSON_THROW_ON_ERROR),LOCK_EX)===false)throw new RuntimeException('Не удалось сохранить данные');}
function e($v):string{return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
function render(string $path,array $data):void{extract($data,EXTR_SKIP);require $path;}
function redirect():never{header('Location: /',true,303);exit;}
function textField(string $key):string{$v=$_POST[$key]??'';return is_string($v)?trim($v):'';}
