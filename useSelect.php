<?
require_once '';
function db_select($query, $params = [])
{
    if ($query) {
        $conn = db_connect(); 
        $stmt = $conn->prepare($query);

        if (!empty($params)) {
            $types = get_param_types($params);
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        $result = $stmt->get_result(); // получае результаты запроса
        $data = $result->fetch_all(MYSQLI_ASSOC); //преобразуем в ассоциативный массив

        $stmt->close();
        $conn->close();

        return $data; // возвращаем ассоциативный массив
    }
}

//пример запроса - 
//$user = db_select("SELECT id FROM users WHERE login = ?", [$login]);

// if (!empty($user)) {
//     $_SESSION['error'] = 'Пользователь с таким логином уже существует';
//     header("Location: ../registration.php");
//     exit();
// }
?>