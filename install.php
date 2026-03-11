<?php
use Bitrix\Highloadblock\HighloadBlockTable;

CModule::IncludeModule('highloadblock');

$hlBlockData = [
    'NAME' => 'DoctorSchedule',
    'TABLE_NAME' => 'doctor_schedule'
];
$hlBlockID = HighloadBlockTable::add($hlBlockData)->getId();

$hlBlock = HighloadBlockTable::getById($hlBlockID)->fetch();
$entity = \Bitrix\Highloadblock\HighloadBlockTable::compileEntity($hlBlock);
$entityClass = $entity->getDataClass();

$fields = [
    ['FIELD_NAME'=>'UF_DOCTOR_ID','USER_TYPE_ID'=>'integer','XML_ID'=>'DOCTOR_ID','MANDATORY'=>'N'],
    ['FIELD_NAME'=>'UF_DAY_OF_WEEK','USER_TYPE_ID'=>'string','XML_ID'=>'DAY_OF_WEEK','MANDATORY'=>'Y'],
    ['FIELD_NAME'=>'UF_START_TIME','USER_TYPE_ID'=>'string','XML_ID'=>'START_TIME','MANDATORY'=>'N'],
    ['FIELD_NAME'=>'UF_END_TIME','USER_TYPE_ID'=>'string','XML_ID'=>'END_TIME','MANDATORY'=>'N'],
    ['FIELD_NAME'=>'UF_IS_WORKING','USER_TYPE_ID'=>'boolean','XML_ID'=>'IS_WORKING','MANDATORY'=>'N']
];

foreach($fields as $field) {
    $obUserField  = new CUserTypeEntity;
    $obUserField->Add(array_merge($field, ['ENTITY_ID'=>"HLBLOCK_{$hlBlockID}"]));
}

echo "HL-блок DoctorSchedule создан с ID: {$hlBlockID}";
?>