<?
function db_connect()
{
    $host = '127.0.0.1:3306';
    $dbname = 'HPC';
    $username = 'root';
    $password = '';

    $dbConnection = new mysqli($host, $username, $password, $dbname);

    if ($dbConnection->connect_error) {
        die("Ошибка подключения: " . $dbConnection->connect_error);
    }
    return $dbConnection;
}

?>