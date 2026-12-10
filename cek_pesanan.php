<?php
/*
  Halaman Cek Pesanan LutpiStore: pembeli melihat status pesanan dengan nomor pesanan + email, tanpa harus masuk.
  Isi dibuat oleh hook tampilan (tema/lutpistore.php, fungsi track()).
*/
  require 'includes/application_top.php';
  if (!class_exists('hook_shop_siteWide_lutpistore')) {
    require DIR_FS_CATALOG . 'templates/default/includes/hooks/shop/siteWide/lutpistore.php';
  }
  $breadcrumb->add('Cek Pesanan', tep_href_link('cek_pesanan.php'));
  $dw_track = (new hook_shop_siteWide_lutpistore())->track();
  require $oscTemplate->map_to_template('template_top.php', 'component');
  echo $dw_track;
  require $oscTemplate->map_to_template('template_bottom.php', 'component');
  require 'includes/application_bottom.php';
