<?php
    @header("Access-Control-Allow-Origin: [::1]:80");
    session_start();
    $data = json_decode(file_get_contents("../storage/count.json"), true);
    if (isset($_SESSION["token"])) {
        send($data);
    }
    else{
        $_SESSION["token"] = md5(round(microtime(true) * 1000));
        if (!file_exists("../storage/count.json")) {
            file_put_contents("../storage/count.json", "{}");
        }
        if (isset($data["count"]) && gettype($data["count"]) == "integer") {
            $data["count"] = $data["count"] + 1;
            file_put_contents("../storage/count.json", json_encode($data));
        }
        else{
            file_put_contents("../storage/count.json", json_encode(["count" => 1]));
            $data["count"] = 1;
        }
        send($data);  
    }
    function send ($data) {
        @header("content-type: application/json");
        print_r(json_encode($data));
    }
?>