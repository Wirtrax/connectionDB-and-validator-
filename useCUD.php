<?
require_once '';
function db_execute($query, $params = [])
{
    if ($query) {
        $conn = db_connect(); // подключаем бд
        $stmt = $conn->prepare($query); // подготавливаем запрос
        
        if (!empty($params)) { // проверяем наличие параметров запроса
            $types = get_param_types($params);//опеределяем тип каждого параметар и получаем в формает 'data' 
            $stmt->bind_param($types, ...$params); // записываем типы и через сперд раскрываем массив 
        }

        $data = $stmt->execute(); // выполняем запрос

        $stmt->close();
        $conn->close();

        return $data; // получаем ответ об успешности выполнения запроса
    }
}
//пример запроса - 
//$success = db_execute(
//     "INSERT INTO users (full_name, phone_number, email, login, password) VALUES (?, ?, ?, ?, ?)",
//     [$fullName, $phoneNumber, $email, $login, $hashedPassword]
// );

// if ($success) {
//     $_SESSION['success'] = 'Регистрация прошла успешно!';
//     header("Location: ../authentication.php");
// } else {
//     $_SESSION['error'] = 'Ошибка регистрации';
//     header("Location: ../registration.php");
// }
// exit();
?>