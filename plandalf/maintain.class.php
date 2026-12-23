<?php
defined('PHPWG_ROOT_PATH') or exit;

class plandalf_maintain extends PluginMaintain
{
  function install($plugin_version, &$errors = [])
  {
    global $conf;
    if (!isset($conf['plandalf'])) {
      conf_update_param('plandalf', ['host'=>'admin.plandalf.dev', 'mode'=>'live', 'every'=>false, 'items'=>[]], true);
    }
  }

  function update($old_version, $new_version, &$errors = [])
  {
    $this->install($new_version, $errors);
  }

  function uninstall()
  {
    conf_delete_param('plandalf');
  }
}
