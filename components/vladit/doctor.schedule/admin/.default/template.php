<form method="post">
<?=bitrix_sessid_post()?>
<table border="1" cellpadding="5">
<tr>
    <th>День</th>
    <th>Начало</th>
    <th>Конец</th>
    <th>Рабочий день</th>
</tr>
<?php foreach($days as $num=>$name):
    $row = $schedule[$num] ?? ['UF_START_TIME'=>'09:00','UF_END_TIME'=>'18:00','UF_IS_WORKING'=>'Y'];
?>
<tr>
<td><?=$name?></td>
<td><input type="time" name="schedule[<?=$num?>][start]" value="<?=$row['UF_START_TIME']?>"></td>
<td><input type="time" name="schedule[<?=$num?>][end]" value="<?=$row['UF_END_TIME']?>"></td>
<td><input type="checkbox" name="schedule[<?=$num?>][working]" value="Y" <?=($row['UF_IS_WORKING']=='Y')?'checked':''?>></td>
</tr>
<?php endforeach;?>
</table>
<input type="submit" value="Сохранить">
</form>