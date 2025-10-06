<?php
$login_url = "https://ewars.ws/api/tp/login";
$headers = array(
    "Content-Type: application/json"
);
$postData = json_encode(array(
    "password" => "sudanewars@123",
    "username" => "sudanewars",
    "client" => "tp-client"
));

$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => $login_url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => "",
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => "POST",
    CURLOPT_POSTFIELDS => $postData,
    CURLOPT_HTTPHEADER => $headers
));

$response = curl_exec($curl);
$err = curl_error($curl);

curl_close($curl);

if ($err) {
    echo "cURL Error #:" . $err;
} else {
    $jsonResponse = json_decode($response, true);
    $AccessToken = $jsonResponse['data']['access_token'];
    echo($AccessToken);

    $headers = array(
        "Authorization: Bearer $AccessToken",
        "Content-Type: application/json"
    );

    $requestData = json_encode(array(
        "aid" => 71,
        "from_date" => "2024-11-01",
        "to_date" => "2024-12-31",
        "form_id" => 3,
        "get_data_with_labels" => true,

    ));

    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => "https://ewars.ws/api/tp/get_collections",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => "",
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 3000,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_POSTFIELDS => $requestData,
        CURLOPT_HTTPHEADER => $headers
    ));
    echo("Retreiving data");

    $response = curl_exec($curl);
    $err = curl_error($curl);

    echo("PHP requests ");

    curl_close($curl);

    if ($err) {
        echo "cURL Error #:" . $err;
    } else {
        $jsonResponse = json_decode($response, true);
        echo($jsonResponse);
        $locations = $jsonResponse['results'];
        // If you want to convert this to a data structure like pandas dataframe
        // you can use the following lines. Note that PHP does not have a direct equivalent,
        // so we can use an array:
        foreach ($locations as $location) {
            print_r($location); // Here you could process each location as needed
        }
    }
}
?>