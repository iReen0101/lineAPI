<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$accessToken = "XgyGWC5ZWpOKm+nsTRFJcKCwOXJgLzFx8l1nAdbG1W7b2+Cpq0etceguAU48rz0i2+rqyaWYG0q+hY4gZRzH1VSYRXzISfaLIUDRc47ombbdhzMhQ0oqDTSBhlFAgE15p/i9o7BMVVTHf9WXT22fPgdB04t89/1O/w1cDnyilFU=";

$content = file_get_contents('php://input');
$arrayJson = json_decode($content, true);

$arrayHeader = array();
$arrayHeader[] = "Content-Type: application/json";
$arrayHeader[] = "Authorization: Bearer {$accessToken}";

//รับข้อความจากผู้ใช้
$message = $arrayJson['events'][0]['message']['text'];

//ส่งข้อความกลับไปยังผู้ใช้งาน
// $arrayPostData['replyToken'] = $arrayJson['events'][0]['replyToken'];
// $arrayPostData['messages'][0]['type'] = "text";
// $arrayPostData['messages'][0]['text'] = "คุณพิมพ์ข้อความ : " . $message;
// replyMsg($arrayHeader, $arrayPostData);

$tracking_number = $message;
$conn = new mysqli("localhost", "lineoa", "lineoa12345*", "lineoa");
$conn->set_charset("utf8");
$sql = "select * from tracking where tracking_number='$tracking_number'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {
        $arrayPostData['replyToken'] = $arrayJson['events'][0]['replyToken'];
        $arrayPostData['messages'][0]['type'] = "text";
        $arrayPostData['messages'][0]['text'] = "พัสดุ " . $row["tracking_number"] . " : " . $row["status"] . " " . $row["datetime"];
        replyMsg($arrayHeader, $arrayPostData);
    }
} else {
    $arrayPostData['replyToken'] = $arrayJson['events'][0]['replyToken'];
    $arrayPostData['messages'][0]['type'] = "text";
    $arrayPostData['messages'][0]['text'] = "ไม่มีหมายเลขพัสดุนี้ ลองพิมพ์ Tracking Number อีกครั้งนะ";
    replyMsg($arrayHeader, $arrayPostData);
}
$conn->close();


function replyMsg($arrayHeader, $arrayPostData)
{
    $strUrl = "https://api.line.me/v2/bot/message/reply";
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $strUrl);
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $arrayHeader);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($arrayPostData));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $result = curl_exec($ch);
    curl_close($ch);
}
exit;
?>