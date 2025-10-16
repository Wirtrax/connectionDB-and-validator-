<?
function get_param_types($params)
{
    $types = '';
    foreach ($params as $param) { // прогоняем каждый элемент массива
        if (is_int($param)) { //проверка на число
            $types .= 'i';
        } elseif (is_float($param)) { // проверка на дробнео число
            $types .= 'd';
        } elseif (is_string($param)) { // проверка на строку
            $types .= 's';
        } else {
            $types .= 'b';
        }
    }
    return $types;// возвращает строку со всеми типами данных по очереди - 'ssssiiisisisidb' 
}

?>