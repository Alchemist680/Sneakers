<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php
    require 'db.php';

    if (!empty($_POST)) {
        $title = $_POST["title"];
        $description = $_POST["description"];
        $price = $_POST["price"];
        $raiting = $_POST["raiting"];
    
        $insert = "INSERT INTO shoes (`id`, `title`, `description`, `price`, `raiting`) VALUES (NULL, '$title', '$description', '$price', '$raiting');";
        mysqli_query(@$link, $insert);
        $id = mysqli_insert_id($link);
    
        $image_name = $_FILES['image']['name'];
        $folder = "images/shoes-img" . $id . ".png";
        $name = $_FILES['image']['tmp_name'];
        move_uploaded_file($name, $folder);

        echo "<h2>Товар добавлен!</h2>";
    }



    ?>
    <h1>Добавление товара</h1>
    <form method="post" action="" enctype='multipart/form-data'>
        <div>
            <label for="title">Название</label>
            <input type="text" id="title" name="title" />
        </div>
        <div>
            <label for="description">Описание</label>
            <input type="text" id="description" name="description" />
        </div>
        <div>
            <label for="price">Цена</label>
            <input type="number" id="price" name="price" />
        </div>
        <div>
            <label for="raiting">Рейтинг (от 1 до 5)</label>
            <input type="number" id="raiting" name="raiting" />
        </div>
        <div>
            <label for="image">Изображение</label>
            <input type="file" id="image" name="image" />
        </div>
        <input type="submit" name="submit_imge" value="Добавить" />
    </form>
</body>

</html>