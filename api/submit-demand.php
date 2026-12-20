<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
function reply(int $status,array $data):never{http_response_code($status);echo json_encode($data,JSON_UNESCAPED_UNICODE);exit;}
function lengthOf(string $s):int{return function_exists('mb_strlen')?mb_strlen($s,'UTF-8'):strlen($s);}
function clipText(string $s,int $n):string{return function_exists('mb_substr')?mb_substr($s,0,$n,'UTF-8'):substr($s,0,$n);}
if($_SERVER['REQUEST_METHOD']!=='POST')reply(405,['ok'=>false,'error'=>'Method not allowed.']);
if(!isset($_SESSION['jp_csrf'],$_POST['csrf'])||!hash_equals($_SESSION['jp_csrf'],(string)$_POST['csrf']))reply(403,['ok'=>false,'error'=>'Session expired. Refresh the page and try again.']);
if(!empty($_POST['website']))reply(200,['ok'=>true,'message'=>'Thank you.','reference'=>'JP-'.strtoupper(bin2hex(random_bytes(3)))]);
$private=dirname(__DIR__,2).DIRECTORY_SEPARATOR.'jaipurpulse-private';
if(!is_dir($private)&&!mkdir($private,0700,true)&&!is_dir($private))reply(500,['ok'=>false,'error'=>'Private storage is unavailable. Please contact the site administrator.']);
@chmod($private,0700);
// Basic abuse throttle: store only a daily salted hash of the client IP, never the raw address.
$ip=(string)($_SERVER['REMOTE_ADDR']??'unknown');$rateFile=$private.'/rate-'.hash('sha256',$ip.'|'.gmdate('Y-m-d')).'.json';$rf=fopen($rateFile,'c+');
if(!$rf)reply(500,['ok'=>false,'error'=>'Request could not be processed.']);
flock($rf,LOCK_EX);$rate=json_decode((string)stream_get_contents($rf),true);if(!is_array($rate))$rate=['count'=>0,'start'=>time()];
if(time()-(int)($rate['start']??time())>3600)$rate=['count'=>0,'start'=>time()];
$rate['count']=(int)($rate['count']??0)+1;rewind($rf);ftruncate($rf,0);fwrite($rf,json_encode($rate));fflush($rf);flock($rf,LOCK_UN);fclose($rf);
if($rate['count']>8)reply(429,['ok'=>false,'error'=>'Too many submissions. Please try again later.']);
$requirement=trim((string)($_POST['requirement']??''));$category=trim((string)($_POST['category']??''));$locality=trim((string)($_POST['locality']??''));$assistance=(($_POST['assistance']??'no')==='yes');
$allowed=['home-property','education-career','business-digital','weddings-events','automotive-mobility','lifestyle-retail',''];
$localities=['Mansarovar','Vaishali Nagar','Malviya Nagar','Jagatpura','Vaishali Nagar Extension','C-Scheme','Raja Park','Bani Park','Pratap Nagar','Sanganer','Jhotwara','Vidhyadhar Nagar','Tonk Road','Ajmer Road','Sitapura','Other Jaipur locality'];
if(lengthOf($requirement)<5||lengthOf($requirement)>1200)reply(422,['ok'=>false,'error'=>'Please enter a requirement between 5 and 1,200 characters.']);
if(!in_array($category,$allowed,true)||!in_array($locality,$localities,true))reply(422,['ok'=>false,'error'=>'Please select a valid category and Jaipur locality.']);
$budget=clipText(trim((string)($_POST['budget']??'Not sure yet')),60);$timeline=clipText(trim((string)($_POST['timeline']??'Exploring')),60);$sub=clipText(trim((string)($_POST['subcategory']??'')),100);
$name=clipText(trim((string)($_POST['customer_name']??'')),80);$phone=preg_replace('/[^0-9+]/','',(string)($_POST['phone']??''));$consent=$assistance&&($_POST['contact_consent']??'')==='yes';
if($assistance&&(!$consent||lengthOf($name)<2||!preg_match('/^\+?[0-9]{10,15}$/',$phone)))reply(422,['ok'=>false,'error'=>'Please provide your name, valid mobile number and contact permission.']);
$ref='JP-'.strtoupper(bin2hex(random_bytes(4)));$now=gmdate('c');
$signal=['reference'=>$ref,'created_at'=>$now,'category'=>$category,'subcategory'=>$sub,'requirement'=>$requirement,'locality'=>$locality,'budget_band'=>$budget,'timeline'=>$timeline,'assistance_requested'=>$assistance,'source'=>'website','status'=>'new'];
$lead=null;if($assistance){$lead=['reference'=>$ref,'created_at'=>$now,'name'=>$name,'phone'=>$phone,'contact_permission'=>true,'contact_purpose'=>'Follow up on this specific JaipurPulse requirement','consent_at'=>$now,'status'=>'awaiting_founder_review','vendor_sharing_consent'=>'not_requested'];}
function appendJson(string $path,array $row):bool{$fp=fopen($path,'c+');if(!$fp)return false;if(!flock($fp,LOCK_EX)){fclose($fp);return false;}$raw=stream_get_contents($fp);$rows=$raw?json_decode($raw,true):[];if(!is_array($rows))$rows=[];$rows[]=$row;rewind($fp);$ok=ftruncate($fp,0)&&fwrite($fp,json_encode($rows,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES))!==false&&fflush($fp);flock($fp,LOCK_UN);fclose($fp);return $ok;}
if(!appendJson($private.'/demand-signals.json',$signal))reply(500,['ok'=>false,'error'=>'Could not save your requirement.']);
if($lead&&!appendJson($private.'/private-leads.json',$lead))reply(500,['ok'=>false,'error'=>'Your requirement was recorded, but contact details could not be saved. Please contact the site administrator.']);
reply(200,['ok'=>true,'reference'=>$ref,'message'=>$assistance?'Your requirement is saved. Our team will review it and contact you about this request. Your details have not been shared with any provider.':'Your requirement is saved anonymously. No phone number was needed.']);
