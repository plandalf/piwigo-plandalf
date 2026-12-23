<?php
/*
Plugin Name: Plandalf
Version: 1.0.0
Description: Place Buy buttons, inline Checkouts and Deadline timers on selected albums and photos.
Plugin URI: https://github.com/plandalf/piwigo-plandalf
Author: Plandalf
Author URI: https://plandalf.com
Has Settings: true
*/
defined('PHPWG_ROOT_PATH') or exit;
require_once __DIR__.'/Markup.php';

use PlandalfPiwigo\Markup;

function plandalf_settings(): array
{
  global $conf;
  $data = $conf['plandalf'] ?? [];
  if (is_string($data)) {
    $data = safe_unserialize($data);
  }
  return (is_array($data) ? $data : []) + [
    'host'=>'admin.plandalf.dev', 'mode'=>'live', 'every'=>false, 'items'=>[]
  ];
}

function plandalf_script(): void
{
  global $template;
  static $loaded = false;
  $host = plandalf_settings()['host'];
  if (!$loaded && is_string($host) && Markup::host($host)) {
    $loaded = true;
    $template->block_html_head([], '<script async src="https://'.htmlspecialchars($host, ENT_QUOTES, 'UTF-8').'/js/plandalf-sdk.js"></script>');
  }
}

function plandalf_display(string $target, int $id): void
{
  global $template;
  $config = plandalf_settings();
  if ($id < 1 || !is_string($config['host']) || !Markup::host($config['host'])) {
    return;
  }
  $photo = $target === 'photo';
  $field = $photo ? 'COMMENT_IMG' : 'CONTENT_DESCRIPTION';
  $description = (string) $template->get_template_vars($field);
  $marker = '[plandalf]';
  $tagged = str_contains($description, $marker);
  $below = $atTag = '';
  foreach ($config['items'] as $item) {
    if ($item['target'] !== $target || $item['id'] !== $id || ($item['tag'] && !$tagged)) {
      continue;
    }
    $html = Markup::render($item['kind'], $item, $config['mode']);
    if ($item['tag']) {
      $atTag .= $html;
    } else {
      $below .= $html;
    }
  }
  if ($tagged) {
    // Photo comments are wrapped in a paragraph. Keep block markup outside it.
    [$before, $after] = explode($marker, $description, 2);
    $template->assign($field, $before.($photo ? '' : $atTag).str_replace($marker, '', $after));
  }
  if ($atTag.$below !== '') {
    if ($photo) {
      $template->concat('ELEMENT_CONTENT', $atTag.$below);
    } elseif ($below !== '') {
      // Album pages have no side padding of their own.
      $template->concat('PLUGIN_INDEX_CONTENT_END', '<div style="padding:0 8px">'.$below.'</div>');
    }
    plandalf_script();
  }
}

if (!defined('IN_ADMIN')) {
  add_event_handler('loc_begin_page_header', function () {
    if (plandalf_settings()['every']) {
      plandalf_script();
    }
  });
  add_event_handler('loc_end_index', function () {
    global $page;
    plandalf_display('album', (int) ($page['category']['id'] ?? 0));
  });
  add_event_handler('loc_end_picture', function () {
    global $page;
    if (empty($page['slideshow'])) {
      plandalf_display('photo', (int) ($page['image_id'] ?? 0));
    }
  });
}
