<?php
defined('IN_ADMIN') && defined('PHPWG_ROOT_PATH') or exit;
use PlandalfPiwigo\Markup;
global $template, $page;
if (!is_admin()) {
  access_denied();
  return;
}
$config = plandalf_settings();
$kinds = [
  'checkout'=>'Buy button (opens a Checkout)',
  'embed'=>'Inline Checkout (shows the form in the page)',
  'timer'=>'Deadline timer (shows a countdown)'
];
$targets = ['album'=>'Album', 'photo'=>'Photo'];
$note = "For Test, add your site's address in Plandalf under Settings > Advanced > Test domains and connect a Stripe test account; without both the checkout is live even when you choose Test.";
$input = array_map('stripslashes', array_filter($_POST, 'is_string'));
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  check_pwg_token();
  $action = $input['action'] ?? '';
  $error = '';
  if ($action === 'settings') {
    if (!Markup::host($input['host'] ?? '') || !isset(Markup::MODES[$input['mode'] ?? ''])) {
      $error = 'Enter a host such as shop.plandalf.dev and choose Live or Test.';
    } else {
      $config['host'] = $input['host'];
      $config['mode'] = $input['mode'];
      $config['every'] = isset($input['every']);
    }
  } elseif ($action === 'place') {
    $item = array_intersect_key($input, array_flip(['kind','link','timer','label','frame','size','align','class','mode','target']));
    $item['id'] = filter_var($input['id'] ?? '', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
    $item['tag'] = isset($input['tag']);
    $kind = $item['kind'] ?? '';
    if ($kind === 'timer') {
      $item['frame'] = $input['show'] ?? 'inline';
    }
    if (!$item['id'] || !isset($targets[$item['target'] ?? ''], $kinds[$kind]) || !Markup::render($kind, $item, $config['mode'])) {
      $error = 'Check the element type, Checkout link or Timer slug and the album or photo ID.';
    } else {
      $config['items'][] = $item;
    }
  } elseif (isset($input['remove']) && ctype_digit($input['remove'])) {
    unset($config['items'][$input['remove']]);
    $config['items'] = array_values($config['items']);
  } else {
    $error = 'Choose an action.';
  }
  if ($error === '') {
    conf_update_param('plandalf', $config, true);
    $page['infos'][] = 'Plandalf settings saved.';
  } else {
    $page['errors'][] = $error;
  }
}
$escape = static fn($s) => htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$token = '<input type="hidden" name="pwg_token" value="'.$escape(get_pwg_token()).'">';
$select = static function ($label, $name, $options, $selected = null) use ($escape) {
  echo '<p><label>'.$escape($label).' <select name="'.$escape($name).'">';
  foreach ($options as $key=>$text) {
    echo '<option value="'.$escape($key).'"'.($selected === $key ? ' selected' : '').'>'.$escape($text).'</option>';
  }
  echo '</select></label></p>';
};
ob_start();
?>
<form class="properties" method="post">
  <?=$token?>
  <fieldset><legend>Place an element</legend>
  <?php $select('Element type', 'kind', $kinds); ?>
  <p><label>Checkout link <input name="link" size="48" placeholder="Link or slug"></label></p>
  <p><label>Timer slug <input name="timer"></label> Deadline timers need your shop’s own host. Optional on a Buy button.</p>
  <p><label>Button text <input name="label" value="Buy now"></label></p>
  <?php
  $select('Opens as', 'frame', Markup::OPEN);
  $select('Checkout size', 'size', Markup::SIZE);
  $select('Alignment', 'align', Markup::ALIGN);
  ?>
  <p><label>CSS class <input name="class" value="plandalf-button"></label></p>
  <?php
  $select('Shows as', 'show', Markup::SHOW);
  $select('Mode', 'mode', [''=>'Site default'] + Markup::MODES);
  echo '<p>'.$escape($note).'</p>';
  $select('Place under', 'target', $targets);
  ?>
  <p><label>Album or photo ID <input type="number" min="1" required name="id"></label></p>
  <p><label><input type="checkbox" name="tag"> Only show when the description contains [plandalf]</label></p>
  <button type="submit" name="action" value="place">Add placement</button></fieldset>
</form>
<form class="properties" method="post">
  <?=$token?>
  <fieldset><legend>Placements</legend>
  <?php foreach ($config['items'] as $index=>$entry): ?>
    <p><?=$escape($targets[$entry['target']].' #'.$entry['id'].' · '.$kinds[$entry['kind']].' · '.($entry['kind']==='timer' ? $entry['timer'] : $entry['link']).($entry['tag']?' [plandalf]':''))?>
    <button type="submit" name="remove" value="<?=$escape($index)?>">Remove</button></p>
  <?php endforeach; ?>
  </fieldset>
</form>
<form class="properties" method="post">
  <?=$token?>
  <fieldset><legend>Site settings</legend>
  <p><label>Plandalf host <input name="host" size="36" required value="<?=$escape($config['host'])?>"></label> Deadline timers need your shop’s own host.</p>
  <?php $select('Mode', 'mode', Markup::MODES, $config['mode']); ?>
  <p><?=$escape($note)?></p>
  <p><label><input type="checkbox" name="every" <?=$config['every']?'checked':''?>> Load on every page</label></p>
  <button type="submit" name="action" value="settings">Save settings</button></fieldset>
</form>
<?php
$template->assign('ADMIN_CONTENT', ob_get_clean());
$template->assign('ADMIN_PAGE_TITLE', 'Plandalf');
