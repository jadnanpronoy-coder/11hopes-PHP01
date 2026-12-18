<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config/config.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('hopes_session');
    session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off','samesite'=>'Lax','path'=>'/']);
    session_start();
}
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
header('X-Frame-Options: SAMEORIGIN');

function e(mixed $v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function url(string $path=''): string { return '/' . ltrim($path, '/'); }
function current_lang(): string { return ($_SESSION['lang'] ?? $_GET['lang'] ?? 'en') === 'bn' ? 'bn' : 'en'; }
function t(string $en, ?string $bn=null): string { return current_lang()==='bn' && $bn ? $bn : $en; }
function csrf_token(): string { if (empty($_SESSION['_csrf'])) $_SESSION['_csrf']=bin2hex(random_bytes(32)); return $_SESSION['_csrf']; }
function verify_csrf(): bool { return isset($_POST['_csrf'],$_SESSION['_csrf']) && hash_equals($_SESSION['_csrf'], (string)$_POST['_csrf']); }
function load_json(string $file, array $fallback=[]): array { $p=dirname(__DIR__).'/app/data/'.$file; if(!is_file($p)) return $fallback; $d=json_decode((string)file_get_contents($p),true); return is_array($d)?$d:$fallback; }
function save_inquiry(array $record): bool {
    if (!is_dir(STORAGE_PATH)) mkdir(STORAGE_PATH, 0770, true);
    // Prefer SQLite where PDO_SQLite is available; use a locked JSON store for minimal PHP installations.
    if (extension_loaded('pdo_sqlite')) {
        try { $db=new PDO('sqlite:'.STORAGE_PATH.'/11hopes.sqlite'); $db->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION); $db->exec('CREATE TABLE IF NOT EXISTS inquiries (id INTEGER PRIMARY KEY AUTOINCREMENT, created_at TEXT NOT NULL, name TEXT NOT NULL, email TEXT NOT NULL, phone TEXT, company TEXT, service TEXT, budget TEXT, contact_method TEXT, preferred_time TEXT, message TEXT NOT NULL, status TEXT NOT NULL DEFAULT \'New\')');
            $q=$db->prepare('INSERT INTO inquiries(created_at,name,email,phone,company,service,budget,contact_method,preferred_time,message) VALUES(:created_at,:name,:email,:phone,:company,:service,:budget,:contact_method,:preferred_time,:message)'); return $q->execute($record);
        } catch(Throwable $ex) { error_log('11HOPES SQLite inquiry fallback: '.$ex->getMessage()); }
    }
    $file=STORAGE_PATH.'/inquiries.json'; $fp=fopen($file,'c+'); if(!$fp) return false; flock($fp,LOCK_EX); $raw=stream_get_contents($fp); $rows=json_decode($raw ?: '[]',true); if(!is_array($rows))$rows=[]; $record['id']=$record['id']??(string)time().'-'.bin2hex(random_bytes(4)); $rows[]=$record; ftruncate($fp,0); rewind($fp); $ok=fwrite($fp,json_encode($rows,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE))!==false; fflush($fp); flock($fp,LOCK_UN); fclose($fp); return $ok;
}
function inquiry_rows(): array {
    if(extension_loaded('pdo_sqlite') && is_file(STORAGE_PATH.'/11hopes.sqlite')) { try{$db=new PDO('sqlite:'.STORAGE_PATH.'/11hopes.sqlite'); return $db->query('SELECT * FROM inquiries ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);}catch(Throwable $e){} }
    $f=STORAGE_PATH.'/inquiries.json'; if(!is_file($f)) return []; $v=json_decode((string)file_get_contents($f),true); return is_array($v)?array_reverse($v):[];
}

function update_inquiry_status(string $id, string $status): bool {
    $allowed=['New','Under Review','Contacted','Discussion in Progress','Quotation Preparation','Quotation Sent','Approved','Rejected','Closed'];
    if(!in_array($status,$allowed,true)) return false;
    if(extension_loaded('pdo_sqlite') && is_file(STORAGE_PATH.'/11hopes.sqlite')) { try { $db=new PDO('sqlite:'.STORAGE_PATH.'/11hopes.sqlite'); $q=$db->prepare('UPDATE inquiries SET status=:status WHERE id=:id'); return $q->execute(['status'=>$status,'id'=>$id]) && $q->rowCount()>0; } catch(Throwable $e) {} }
    $file=STORAGE_PATH.'/inquiries.json'; if(!is_file($file)) return false; $fp=fopen($file,'c+'); if(!$fp)return false; flock($fp,LOCK_EX); $rows=json_decode(stream_get_contents($fp) ?: '[]',true); if(!is_array($rows))$rows=[]; $found=false; foreach($rows as &$row){if((string)($row['id']??'')===$id){$row['status']=$status;$found=true;break;}} unset($row); if($found){ftruncate($fp,0);rewind($fp);fwrite($fp,json_encode($rows,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));fflush($fp);} flock($fp,LOCK_UN);fclose($fp);return $found;
}

function page_title(string $slug): string { $m=load_json('page-meta.json'); return $m[$slug]['title'] ?? '11HOPES | Big ideas deserve better systems.'; }

function cms_defaults(): array {
    $services=load_json('services.json'); $intros=[]; foreach($services as $slug=>$item)$intros[$slug]=$item['intro']??'';
    return ['tagline'=>'Big ideas deserve better systems.','home_headline'=>'Ideas into impact.','home_intro'=>'One connected vision for the systems, experiences and technology that move your business forward.','contact_email'=>'11hopes.bd@gmail.com','phone'=>'+880 1935-932755','office_location'=>'Matuail, Dhaka, Bangladesh','service_intros'=>$intros];
}
function cms_content(): array {
    $defaults=cms_defaults(); $file=STORAGE_PATH.'/cms-content.json'; if(!is_file($file))return $defaults;
    $saved=json_decode((string)file_get_contents($file),true); if(!is_array($saved))return $defaults;
    return array_replace_recursive($defaults,$saved);
}
function save_cms_content(array $content): bool {
    if(!is_dir(STORAGE_PATH))mkdir(STORAGE_PATH,0770,true);
    $file=STORAGE_PATH.'/cms-content.json'; $fp=fopen($file,'c+'); if(!$fp)return false;
    flock($fp,LOCK_EX); ftruncate($fp,0); rewind($fp); $ok=fwrite($fp,json_encode($content,JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE))!==false; fflush($fp); flock($fp,LOCK_UN); fclose($fp); return $ok;
}
