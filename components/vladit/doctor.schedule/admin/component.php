<?php
use Bitrix\Highloadblock as HL;
CModule::IncludeModule("highloadblock");

$hlblock = HL\HighloadBlockTable::getList(['filter'=>['=NAME'=>'DoctorSchedule']])->fetch();
$entity = HL\HighloadBlockTable::compileEntity($hlblock);
$entityClass = $entity->getDataClass();



$rsData = $entityClass::getList(['order'=>['UF_DAY_OF_WEEK'=>'ASC']]);
$schedule = [];
while($arData = $rsData->fetch()) $schedule[$arData['UF_DAY_OF_WEEK']] = $arData;

$days = ['1'=>'Понедельник','2'=>'Вторник','3'=>'Среда','4'=>'Четверг','5'=>'Пятница','6'=>'Суббота','7'=>'Воскресенье'];
require_once('.default/template.php');
?>