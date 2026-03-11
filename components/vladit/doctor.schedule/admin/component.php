<?php
use Bitrix\Highloadblock as HL;
CModule::IncludeModule("highloadblock");

$hlblock = HL\HighloadBlockTable::getList(['filter'=>['=NAME'=>'DoctorSchedule']])->fetch();
$entity = HL\HighloadBlockTable::compileEntity($hlblock);
$entityClass = $entity->getDataClass();

if($_SERVER['REQUEST_METHOD'] === 'POST' && check_bitrix_sessid()) {
    foreach($_POST['schedule'] as $day => $data) {
        $entityClass::delete(['UF_DAY_OF_WEEK'=>$day]);
        $entityClass::add([
            'UF_DAY_OF_WEEK'=>$day,
            'UF_START_TIME'=>$data['start'],
            'UF_END_TIME'=>$data['end'],
            'UF_IS_WORKING'=>$data['working'] ?? 'N'
        ]);
    }
    LocalRedirect($APPLICATION->GetCurPageParam());
}

$rsData = $entityClass::getList(['order'=>['UF_DAY_OF_WEEK'=>'ASC']]);
$schedule = [];
while($arData = $rsData->fetch()) $schedule[$arData['UF_DAY_OF_WEEK']] = $arData;

$days = ['1'=>'Понедельник','2'=>'Вторник','3'=>'Среда','4'=>'Четверг','5'=>'Пятница','6'=>'Суббота','7'=>'Воскресенье'];
require_once('.default/template.php');
?>