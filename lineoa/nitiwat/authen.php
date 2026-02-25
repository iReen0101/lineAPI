<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$LineUserID = $_POST["LineUserID"];
//$LineUserID = "1234567890";
$username = $_POST['username'];
$password = $_POST['password'];
$authen_result = psupassport_authentication($username, $password);

if ($authen_result["status"] == 1) {
    print_r($authen_result);

    $StaffID = $authen_result["result"][3];
    $Email = $authen_result["result"][13];
    $Username = $authen_result["result"][0];

    insertLineConnect($LineUserID, $Username, "nitiwat.t");
    LinkRichmenuToUser($LineUserID);


}


function psupassport_authentication($username, $password)
{
    $params = array('username' => "$username", 'password' => "$password");

    $url = "https://passport.psu.ac.th/authentication/authentication.asmx?WSDL";
    $client = new SoapClient($url, array("trace" => 1, "exceptions" => 0, "cache_wsdl" => 0));
    $result = $client->GetUserDetails($params);
    $authen_data = [];
    if (!is_a($result, "SoapFault")) {
        $authen_data = [
            "status" => true,
            "result" => $result->GetUserDetailsResult->string,
        ];
    } else {
        $authen_data = [
            "status" => false,
            "result" => $result->faultstring,
        ];
    }
    return $authen_data;
}

function insertLineConnect($LineUserID, $PSUPassportUsername, $StudentID)
{
    $conn = new mysqli("localhost", "lineoa", "lineoa12345*", "lineoa");
    $conn->set_charset("utf8");
    $sql = "INSERT INTO LineConnect (LineUserID, PSUPassportUsername, StudentID)
    VALUES ('$LineUserID', '$PSUPassportUsername', '$StudentID')";
    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

function LinkRichmenuToUser($LineUserID)
{
    $curl = curl_init();

    curl_setopt_array(
        $curl,
        array(
            CURLOPT_URL => "https://api.line.me/v2/bot/user/" . $LineUserID . "/richmenu/richmenu-8e1ce04870d6ca389a947c42f90eafd9",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_HTTPHEADER => array(
                'Authorization: Bearer XgyGWC5ZWpOKm+nsTRFJcKCwOXJgLzFx8l1nAdbG1W7b2+Cpq0etceguAU48rz0i2+rqyaWYG0q+hY4gZRzH1VSYRXzISfaLIUDRc47ombbdhzMhQ0oqDTSBhlFAgE15p/i9o7BMVVTHf9WXT22fPgdB04t89/1O/w1cDnyilFU=',
                "Content-Length: 0"
            ),
        )
    );

    $response = curl_exec($curl);

    curl_close($curl);

}

?>