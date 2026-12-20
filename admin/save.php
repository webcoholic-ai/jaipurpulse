<?php
declare(strict_types=1);
session_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
function out(int $code,array $data):never{http_response_code($code);echo json_encode($data,JSON_UNESCAPED_UNICODE);exit;}
function clean(string $v,int $max=500):string{$v=trim(strip_tags($v));return function_exists('mb_substr')?mb_substr($v,0,$max,'UTF-8'):substr($v,0,$max);}
if($_SERVER['REQUEST_METHOD']!=='POST')out(405,['ok'=>false,'error'=>'POST required.']);
if(empty($_SESSION['jp_admin']))out(401,['ok'=>false,'error'=>'Admin login required.']);
if(!isset($_SESSION['jp_admin_csrf'],$_POST['csrf'])||!hash_equals($_SESSION['jp_admin_csrf'],(string)$_POST['csrf']))out(403,['ok'=>false,'error'=>'Security token expired. Reload the admin page.']);
$private=dirname(__DIR__,2).DIRECTORY_SEPARATOR.'jaipurpulse-private';
if(!is_dir($private)||!is_writable($private))out(500,['ok'=>false,'error'=>'Private storage is not writable.']);
function readRows(string $path):array{if(!is_file($path))return[];$v=json_decode((string)file_get_contents($path),true);return is_array($v)?$v:[];}
function writeRows(string $path,array $rows):bool{$fp=fopen($path,'c+');if(!$fp)return false;if(!flock($fp,LOCK_EX)){fclose($fp);return false;}rewind($fp);$ok=ftruncate($fp,0)&&fwrite($fp,json_encode($rows,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES))!==false&&fflush($fp);flock($fp,LOCK_UN);fclose($fp);@chmod($path,0600);return $ok;}
function appendRow(string $path,array $row):bool{$fp=fopen($path,'c+');if(!$fp)return false;if(!flock($fp,LOCK_EX)){fclose($fp);return false;}$raw=stream_get_contents($fp);$rows=$raw?json_decode($raw,true):[];if(!is_array($rows))$rows=[];$rows[]=$row;rewind($fp);$ok=ftruncate($fp,0)&&fwrite($fp,json_encode($rows,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES))!==false&&fflush($fp);flock($fp,LOCK_UN);fclose($fp);@chmod($path,0600);return $ok;}
$action=(string)($_POST['action']??'');$now=gmdate('c');
$categories=['home-property','education-career','business-digital','weddings-events','automotive-mobility','lifestyle-retail'];
if($action==='impact_add'){
$title=clean((string)($_POST['title']??''),180);$summary=clean((string)($_POST['summary']??''),1800);$source=clean((string)($_POST['source_name']??''),180);$url=clean((string)($_POST['source_url']??''),500);$date=(string)($_POST['published_date']??'');$region=clean((string)($_POST['geography']??'Jaipur / Rajasthan'),140);$sectors=clean((string)($_POST['sectors']??''),500);$impact=clean((string)($_POST['business_impact']??''),1800);$actions=clean((string)($_POST['actions']??''),1500);$confidence=(string)($_POST['confidence']??'medium');$horizon=(string)($_POST['horizon']??'near_term');
if($title===''||$summary===''||$source===''||$date===''||$sectors===''||$impact===''||$actions==='')out(422,['ok'=>false,'error'=>'Complete the headline, source, date, affected sectors, business impact and recommended actions.']);
if($url!==''&&!preg_match('~^https?://~i',$url))out(422,['ok'=>false,'error'=>'Source URL must start with http:// or https://.']);
if(!in_array($confidence,['low','medium','high'],true)||!in_array($horizon,['immediate','near_term','long_term'],true))out(422,['ok'=>false,'error'=>'Invalid confidence or impact horizon.']);
$row=['id'=>'IMP-'.strtoupper(bin2hex(random_bytes(4))),'created_at'=>$now,'title'=>$title,'summary'=>$summary,'source_name'=>$source,'source_url'=>$url,'published_date'=>$date,'geography'=>$region,'affected_sectors'=>array_values(array_filter(array_map('trim',explode(',',$sectors)))),'business_impact'=>$impact,'recommended_actions'=>$actions,'confidence'=>$confidence,'impact_horizon'=>$horizon,'review_status'=>'pending','reviewed_at'=>'','reviewed_by'=>''];
if(!appendRow($private.'/business-impacts.json',$row))out(500,['ok'=>false,'error'=>'Could not save business impact update.']);out(200,['ok'=>true,'message'=>'Business impact briefing saved as pending review.']);
}
if($action==='impact_status'){
$id=(string)($_POST['id']??'');$status=(string)($_POST['status']??'');if(!in_array($status,['verified','rejected','pending'],true))out(422,['ok'=>false,'error'=>'Invalid status.']);$path=$private.'/business-impacts.json';$rows=readRows($path);$found=false;foreach($rows as &$row){if(($row['id']??'')===$id){$row['review_status']=$status;$row['reviewed_at']=$status==='verified'?$now:'';$row['reviewed_by']='admin';$found=true;break;}}unset($row);if(!$found||!writeRows($path,$rows))out(404,['ok'=>false,'error'=>'Business impact update not found or could not be updated.']);out(200,['ok'=>true,'message'=>'Business impact status updated.']);
}
if($action==='vendor_add'){
$name=clean((string)($_POST['business_name']??''),140);$category=(string)($_POST['category']??'');$services=clean((string)($_POST['services']??''),1000);$localities=clean((string)($_POST['localities']??''),500);$source=clean((string)($_POST['source']??''),500);$evidence=clean((string)($_POST['evidence']??''),1500);$phone=clean((string)($_POST['phone']??''),30);$website=clean((string)($_POST['website']??''),250);$address=clean((string)($_POST['address']??''),300);
if($name===''||!in_array($category,$categories,true)||$source===''||$evidence==='')out(422,['ok'=>false,'error'=>'Business name, category, discovery source and verification evidence are required.']);
if($website!==''&&!preg_match('~^https?://~i',$website))out(422,['ok'=>false,'error'=>'Website must start with https:// or http://.']);
$row=['id'=>'VEN-'.strtoupper(bin2hex(random_bytes(4))),'created_at'=>$now,'business_name'=>$name,'category'=>$category,'services'=>$services,'localities_served'=>array_values(array_filter(array_map('trim',explode(',',$localities)))),'address'=>$address,'phone'=>$phone,'website'=>$website,'source'=>$source,'evidence'=>$evidence,'verification_status'=>'pending','verified_at'=>'','verified_by'=>'','service_capacity'=>'','response_notes'=>'','private_notes'=>''];
if(!appendRow($private.'/vendors.json',$row))out(500,['ok'=>false,'error'=>'Could not save vendor record.']);out(200,['ok'=>true,'message'=>'Vendor saved as pending verification.']);
}
if($action==='rate_add'){
$service=clean((string)($_POST['service']??''),160);$category=(string)($_POST['category']??'');$locality=clean((string)($_POST['locality']??''),120);$unit=clean((string)($_POST['unit']??''),40);$min=(float)($_POST['min_rate']??-1);$max=(float)($_POST['max_rate']??-1);$sourceType=(string)($_POST['source_type']??'');$sourceName=clean((string)($_POST['source_name']??''),180);$sourceUrl=clean((string)($_POST['source_url']??''),500);$date=(string)($_POST['observation_date']??'');$spec=clean((string)($_POST['specification']??''),1200);$gst=(string)($_POST['gst']??'unknown');$notes=clean((string)($_POST['notes']??''),1000);
$types=['written_vendor_quote','published_rate_card','invoice','consumer_report','official_schedule','other'];
if($service===''||!in_array($category,$categories,true)||$locality===''||$unit===''||$min<0||$max<$min||!in_array($sourceType,$types,true)||$sourceName===''||$date===''||$spec==='')out(422,['ok'=>false,'error'=>'Complete all required fields. Rates must be non-negative and maximum must be at least minimum.']);
if($sourceUrl!==''&&!preg_match('~^https?://~i',$sourceUrl))out(422,['ok'=>false,'error'=>'Source URL must start with http:// or https://.']);
$row=['id'=>'RATE-'.strtoupper(bin2hex(random_bytes(4))),'created_at'=>$now,'service_category'=>$category,'service'=>$service,'locality'=>$locality,'unit'=>$unit,'min_rate_inr'=>$min,'max_rate_inr'=>$max,'currency'=>'INR','source_type'=>$sourceType,'source_name'=>$sourceName,'source_url'=>$sourceUrl,'observation_date'=>$date,'valid_until'=>'','includes_gst'=>$gst,'includes_material'=>'unknown','includes_labour'=>'unknown','transport_installation'=>'unknown','specification'=>$spec,'sample_count'=>1,'validation_status'=>'pending','verified_by'=>'','verified_at'=>'','confidence'=>'low','notes'=>$notes];
if(!appendRow($private.'/rate-observations.json',$row))out(500,['ok'=>false,'error'=>'Could not save rate observation.']);out(200,['ok'=>true,'message'=>'Rate observation saved as pending evidence review.']);
}
if($action==='vendor_status'){
$id=(string)($_POST['id']??'');$status=(string)($_POST['status']??'');if(!in_array($status,['verified','rejected','pending'],true))out(422,['ok'=>false,'error'=>'Invalid status.']);$path=$private.'/vendors.json';$rows=readRows($path);$found=false;foreach($rows as &$row){if(($row['id']??'')===$id){$row['verification_status']=$status;$row['verified_at']=$status==='verified'?$now:'';$row['verified_by']='admin';$found=true;break;}}unset($row);if(!$found||!writeRows($path,$rows))out(404,['ok'=>false,'error'=>'Vendor not found or could not be updated.']);out(200,['ok'=>true,'message'=>'Vendor status updated.']);
}
if($action==='rate_status'){
$id=(string)($_POST['id']??'');$status=(string)($_POST['status']??'');if(!in_array($status,['verified','rejected','pending'],true))out(422,['ok'=>false,'error'=>'Invalid status.']);$path=$private.'/rate-observations.json';$rows=readRows($path);$found=false;foreach($rows as &$row){if(($row['id']??'')===$id){$row['validation_status']=$status;$row['verified_at']=$status==='verified'?$now:'';$row['verified_by']='admin';$row['confidence']=$status==='verified'?'medium':'low';$found=true;break;}}unset($row);if(!$found||!writeRows($path,$rows))out(404,['ok'=>false,'error'=>'Rate observation not found or could not be updated.']);out(200,['ok'=>true,'message'=>'Rate status updated.']);
}
if($action==='locality_fact_add'){
$locality=clean((string)($_POST['locality']??''),140);$topic=clean((string)($_POST['topic']??''),100);$fact=clean((string)($_POST['fact']??''),1500);$source=clean((string)($_POST['source_name']??''),180);$url=clean((string)($_POST['source_url']??''),500);$date=(string)($_POST['source_date']??'');$notes=clean((string)($_POST['notes']??''),800);
if($locality===''||$topic===''||$fact===''||$source===''||$date==='')out(422,['ok'=>false,'error'=>'Locality, topic, fact, source and source date are required.']);
if($url!==''&&!preg_match('~^https?://~i',$url))out(422,['ok'=>false,'error'=>'Source URL must start with http:// or https://.']);
$row=['id'=>'LOC-'.strtoupper(bin2hex(random_bytes(4))),'created_at'=>$now,'locality'=>$locality,'topic'=>$topic,'fact'=>$fact,'source_name'=>$source,'source_url'=>$url,'source_date'=>$date,'review_status'=>'pending','reviewed_at'=>'','reviewed_by'=>'','notes'=>$notes];
if(!appendRow($private.'/locality-facts.json',$row))out(500,['ok'=>false,'error'=>'Could not save locality fact.']);out(200,['ok'=>true,'message'=>'Locality evidence saved as pending review.']);
}
if($action==='locality_fact_status'){
$id=(string)($_POST['id']??'');$status=(string)($_POST['status']??'');if(!in_array($status,['verified','rejected','pending'],true))out(422,['ok'=>false,'error'=>'Invalid status.']);$path=$private.'/locality-facts.json';$rows=readRows($path);$found=false;foreach($rows as &$row){if(($row['id']??'')===$id){$row['review_status']=$status;$row['reviewed_at']=$status==='verified'?$now:'';$row['reviewed_by']='admin';$found=true;break;}}unset($row);if(!$found||!writeRows($path,$rows))out(404,['ok'=>false,'error'=>'Locality fact not found or could not be updated.']);out(200,['ok'=>true,'message'=>'Locality evidence status updated.']);
}
if($action==='consent_add'){
$ref=clean((string)($_POST['requirement_ref']??''),50);$vendor=clean((string)($_POST['vendor_id']??''),50);$fields=isset($_POST['fields'])&&is_array($_POST['fields'])?array_values(array_intersect($_POST['fields'],['customer_name','phone','requirement','locality','budget_band','timeline'])):[];$channel=(string)($_POST['channel']??'');$approvedAt=clean((string)($_POST['approved_at']??''),80);$proof=clean((string)($_POST['proof']??''),1000);
if($ref===''||$vendor===''||!$fields||$channel===''||$approvedAt===''||$proof==='')out(422,['ok'=>false,'error'=>'Requirement, named vendor, exact fields, consent channel, approval time and evidence are required.']);
$vendors=readRows($private.'/vendors.json');$exists=false;foreach($vendors as $v)if(($v['id']??'')===$vendor&&($v['verification_status']??'')==='verified')$exists=true;if(!$exists)out(422,['ok'=>false,'error'=>'Select a vendor with verified status.']);
$leads=readRows($private.'/private-leads.json');$leadExists=false;foreach($leads as $l)if(($l['reference']??'')===$ref)$leadExists=true;if(!$leadExists)out(422,['ok'=>false,'error'=>'No private assistance request matches this reference.']);
$row=['id'=>'CON-'.strtoupper(bin2hex(random_bytes(4))),'created_at'=>$now,'requirement_ref'=>$ref,'vendor_id'=>$vendor,'approved_fields'=>$fields,'consent_channel'=>$channel,'customer_approval_time'=>$approvedAt,'consent_evidence'=>$proof,'status'=>'active','withdrawn_at'=>'','recorded_by'=>'admin'];
if(!appendRow($private.'/provider-consents.json',$row))out(500,['ok'=>false,'error'=>'Could not save consent record.']);out(200,['ok'=>true,'message'=>'Consent record saved. This records approval; it does not send data to the provider.']);
}
if($action==='consent_status'){$id=(string)($_POST['id']??'');$status=(string)($_POST['status']??'');if($status!=='withdrawn')out(422,['ok'=>false,'error'=>'Only withdrawal can be recorded here.']);$path=$private.'/provider-consents.json';$rows=readRows($path);$found=false;foreach($rows as &$row){if(($row['id']??'')===$id){$row['status']='withdrawn';$row['withdrawn_at']=$now;$found=true;break;}}unset($row);if(!$found||!writeRows($path,$rows))out(404,['ok'=>false,'error'=>'Consent record not found or could not be updated.']);out(200,['ok'=>true,'message'=>'Consent withdrawal recorded. Do not make further introductions under this consent.']);}
out(400,['ok'=>false,'error'=>'Unknown action.']);
