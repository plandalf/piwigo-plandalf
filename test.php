<?php
function check($value) {
    if (!$value) throw new Exception('Failure on line '.debug_backtrace()[0]['line']);
}
define('PHPWG_ROOT_PATH',__DIR__.'/.sandbox/piwigo/');
if (is_file(PHPWG_ROOT_PATH.'include/functions_plugins.inc.php')) {
    require PHPWG_ROOT_PATH.'include/functions_plugins.inc.php';
} else {
    class PluginMaintain { function __construct($id) {} }
    function add_event_handler($name,$handler) { $GLOBALS['events'][$name]=$handler; }
    function trigger_notify($name) { $GLOBALS['events'][$name](); }
}
function conf_update_param($key,$data,$refresh) { $GLOBALS['conf'][$key]=serialize($data); }
function conf_delete_param($key) { unset($GLOBALS['conf'][$key]); }
function safe_unserialize($data) { return unserialize($data); }
function get_pwg_token(){return 'fixture';}
function check_pwg_token(){if (empty($_POST['pwg_token'])) throw new RuntimeException('CSRF');}
function is_admin(){return $GLOBALS['admin'];}
function access_denied(){throw new RuntimeException('Denied');}
function form($post) {
    $_SERVER['REQUEST_METHOD']=$post?'POST':'GET';
    $_POST=$post;
    include __DIR__.'/plandalf/admin.php';
}
$template=new class {
    public array $vars=[], $head=[];
    function assign($name,$value){$this->vars[$name]=$value;}
    function get_template_vars($name){return $this->vars[$name]??null;}
    function concat($name,$value){$this->vars[$name]=($this->vars[$name]??'').$value;}
    function block_html_head($params,$content){$this->head[]=$content;}
};
require 'plandalf/main.inc.php';
require 'plandalf/maintain.class.php';
$maintain=new plandalf_maintain('plandalf');
$maintain->install('1.0.0');
$page=['category'=>['id'=>5],'image_id'=>6];
trigger_notify('loc_begin_page_header');
trigger_notify('loc_end_index');
check(!$template->head);
define('IN_ADMIN',true);
$admin=false;
try {form([]);check(false);} catch(RuntimeException $e){check($e->getMessage()==='Denied');}
$admin=true;
try {form(['action'=>'settings']);check(false);} catch(RuntimeException $e){check($e->getMessage()==='CSRF');}
form([]);
foreach (['Centred box','Panel from the side','Sheet from the bottom','Full screen','Floating bar','Strip at the top of the page','In the page','Site default','Live','Test','Wide','Compact','Standard'] as $label) {
    check(str_contains($template->vars['ADMIN_CONTENT'],'>'.$label.'</option>'));
}
$token=['pwg_token'=>'fixture'];
foreach (['example.com','plandalf.dev','x.plandalf.dev/','-x.plandalf.dev'] as $host) {
    form($token+['action'=>'settings','host'=>$host,'mode'=>'live']);
    check(plandalf_settings()['host']==='admin.plandalf.dev');
}
form($token+['action'=>'settings','host'=>'shop.plandalf.dev','mode'=>'test']);
$add=$token+['action'=>'place','target'=>'album','id'=>'5','kind'=>'checkout'];
foreach (['','bad!','https://x/','https://user@host/slug'] as $link) {
    form(['link'=>$link]+$add);
    check(!plandalf_settings()['items']);
}
form(['link'=>'https://example.org/buy/course?x=1','label'=>'<x>','class'=>'"bad','timer'=>'spring']+$add);
form(['target'=>'photo','id'=>'6','kind'=>'embed','link'=>'course','tag'=>'on']+$add);
form(['target'=>'photo','id'=>'6','kind'=>'timer','timer'=>'spring','show'=>'bar','tag'=>'on']+$add);
$maintain->update('1.0.0','1.0.0');
check(count(plandalf_settings()['items'])===3);
trigger_notify('loc_end_picture');
check(!$template->head);
$page['image_id']=7;
$template->assign('COMMENT_IMG','[plandalf]');
trigger_notify('loc_end_picture');
check(!$template->head);
$page['image_id']=6;
$template->assign('COMMENT_IMG','[plandalf]');
trigger_notify('loc_end_picture');
trigger_notify('loc_end_index');
$buy=$template->vars['PLUGIN_INDEX_CONTENT_END'];
foreach (['&lt;x&gt;','&quot;bad','present="course"','apply-promo="spring"','mode="test"'] as $part) check(str_contains($buy,$part));
check($template->head===['<script async src="https://shop.plandalf.dev/js/plandalf-sdk.js"></script>']);
check(str_contains($template->vars['ELEMENT_CONTENT'],'mount="course"'));
check(str_contains($template->vars['ELEMENT_CONTENT'],'promo="spring" data-plandalf-frame="bar"'));
form($token+['remove'=>'0']);
check(count(plandalf_settings()['items'])===2);
form(['kind'=>'timer','timer'=>'spring','tag'=>'on']+$add);
$template->assign('CONTENT_DESCRIPTION','A[plandalf]B');
trigger_notify('loc_end_index');
check($template->vars['CONTENT_DESCRIPTION']==='A<div data-plandalf-promo="spring" data-plandalf-frame="inline"></div>B');
$conf['plandalf']=plandalf_settings();
$conf['plandalf']['host']='evil.example';
$template->assign('CONTENT_DESCRIPTION','[plandalf]');
trigger_notify('loc_end_index');
check($template->vars['CONTENT_DESCRIPTION']==='[plandalf]');
$maintain->uninstall();
check(!isset($conf['plandalf']));
echo "Passed\n";
