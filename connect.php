$mysqli = new mysqli("localhost", "root", "", "FoodSite");
if (!$mysqli) {
    die("Ошибка подключения");
}