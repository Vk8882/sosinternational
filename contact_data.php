<?php
$name = $_POST['name'];
$number = $_POST['number'];
$email = $_POST['email'];
$message = $_POST['message'];
$subject = $_POST['subject'];
$project = $_POST['project_name'];

echo $project;
exit();

$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://soserp.katsamsoft.com/api/resource/Website%20Contact%20Us%20Form',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>' {
    "full_name": "'.$name.'",
    "mobile_number":"'.$number.'",
    "email":"'.$email.'",
    "subject": "'.$subject.'",
    "message": "'.$message.'",
    "project":"'.$project.'"
}',


  CURLOPT_HTTPHEADER => array(
    'Authorization: Token ac760971845ff65:108f1c523809c0f',
    'Content-Type: application/json',
  ),
));

$response = curl_exec($curl);

curl_close($curl);
 header('location:contact.php?action=done');
?>

