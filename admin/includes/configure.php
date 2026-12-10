<?php
// set the level of error reporting
  error_reporting(E_ALL);

  const HTTP_SERVER = 'http://localhost:8088';
  const COOKIE_OPTIONS = [
    'lifetime' => 0,
    'domain' => 'localhost',
    'path' => '/lutpistore/admin',
    'samesite' => 'Lax',
  ];
  const DIR_WS_ADMIN = '/lutpistore/admin/';

  const DIR_FS_DOCUMENT_ROOT = '/Users/macpro/Desktop/Lutpi_commerce/';
  const DIR_FS_ADMIN = '/Users/macpro/Desktop/Lutpi_commerce/admin/';
  const DIR_FS_BACKUP = DIR_FS_ADMIN . 'backups/';

  const HTTP_CATALOG_SERVER = 'http://localhost:8088';
  const DIR_WS_CATALOG = '/lutpistore/';
  const DIR_FS_CATALOG = '/Users/macpro/Desktop/Lutpi_commerce/';

  date_default_timezone_set(date_default_timezone_get());

// If you are asked to provide configure.php details
// please remove the data below before sharing
  const DB_SERVER = 'localhost';
  const DB_SERVER_USERNAME = 'root';
  const DB_SERVER_PASSWORD = '';
  const DB_DATABASE = 'lutpistore_db';
