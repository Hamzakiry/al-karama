<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
function answer($code,$message){http_response_code($code);echo json_encode(array_merge(['message'=>$message],$code===201?['reference'=>$GLOBALS['record']['reference'],'received_at'=>$GLOBALS['record']['received_at']]:[]),JSON_UNESCAPED_UNICODE);exit;}
if($_SERVER['REQUEST_METHOD']!=='POST')answer(405,'Méthode non autorisée.');
if(($_SERVER['HTTP_X_SCHOOL_REQUEST']??'')!=='local-form'||strpos($_SERVER['CONTENT_TYPE']??'','application/json')!==0)answer(415,'Format non autorisé.');
$raw=file_get_contents('php://input',false,null,0,10001);
if(strlen($raw)>10000)answer(413,'Demande trop longue.');
$data=json_decode($raw,true);if(!is_array($data))answer(400,'Demande invalide.');
$kind=$data['kind']??'';
$keys=$kind==='contact'?['name','email','subject','message']:($kind==='registration'?['nomComplet','dateNaissance','niveau','parentNom','parentTel']:[]);
if(!$keys)answer(400,'Type de demande invalide.');
$record=['reference'=>'AK-'.strtoupper(bin2hex(random_bytes(5))),'kind'=>$kind,'received_at'=>gmdate('c')];
foreach($keys as $key){$v=$data[$key]??null;if(!is_string($v)||trim($v)===''||strlen($v)>($key==='message'?8000:600))answer(422,'Veuillez vérifier les champs obligatoires.');$record[$key]=trim($v);}
if($kind==='contact'&&!filter_var($record['email'],FILTER_VALIDATE_EMAIL))answer(422,'Adresse e-mail invalide.');
if($kind==='registration'){
 $date=DateTime::createFromFormat('!Y-m-d',$record['dateNaissance']);
 if(!$date||$date->format('Y-m-d')!==$record['dateNaissance']||$date>new DateTime('today'))answer(422,'Date de naissance invalide.');
 if(!preg_match('/^[+0-9 ().-]{8,25}$/',$record['parentTel']))answer(422,'Numéro de téléphone invalide.');
 $levels=['premiere-annee-prescolaire','deuxieme-annee-prescolaire','1aep','2aep','3aep','4aep','5aep','6aep','1college','2college','3college','1lycee','2lycee'];
 if(!in_array($record['niveau'],$levels,true))answer(422,'Niveau scolaire invalide.');
}
try {
 require_once __DIR__ . '/../app/storage.php';
 save_request($record);
} catch (Throwable $error) {
 answer(500,'Enregistrement indisponible. Réessayez plus tard.');
}
answer(201,'Demande enregistrée localement. Aucun courriel envoyé ; cette préinscription ne vaut pas confirmation d’inscription.');
