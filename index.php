<?php

require('db.php');

//get url and methods
$uri = explode('/', $_SERVER['REQUEST_URI']);
$method = $_SERVER['REQUEST_METHOD'];


if ($uri[1] !== 'posts') {
    echo "URL not found!";
}

$id = $uri[2] ?? null;

//check if method and id is both set
if ($id && $method) {

    if ($method === 'GET') {
        $stmt = $conn->query("SELECT * FROM posts WHERE id = $id");

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        var_dump($result);
    } elseif ($method === 'PATCH') {

        $data = json_decode(file_get_contents("php://input"), true);

        $sql = 'UPDATE posts SET title = :title, content = :content WHERE id = :id';

        $stmt = $conn->prepare($sql);

        $update = $stmt->execute([':title' => $data['title'], ':content' => $data['content'], ':id' => $id]);

        if (! $update) {
            echo "some shit happened";
            exit;
        }

        echo "Posts has been updated";
    } elseif ($method === 'DELETE') {
        $sql = "DELETE FROM posts WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $delete = $stmt->execute([':id' => $id]);

        if (! $delete) {
            echo "something went wrong";
            exit;
        }

        echo "Post has been deleted";
    }
} else {
    if ($method === 'GET') {
        //run get request to db
        $stmt = $conn->query("SELECT * FROM posts");

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        var_dump($result);
    } elseif ($method === 'POST') {
        //run insert to database

        //fetch data from the url
        $data = json_decode(file_get_contents("php://input"), true);

        $sql = "INSERT INTO posts (title, content) VALUES (:title, :content)";

        $stmt = $conn->prepare($sql);

        $insert = $stmt->execute([':title' => $data['title'], ':content' => $data['content']]);

        if (! $insert) {
            echo "Something went wrong!";
            exit;
        }

        echo "New posts created";
    }
}
