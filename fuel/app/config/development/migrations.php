<?php
return array (
  'version' => array(  
    'app' => array(    
      'default' => array(      
        0 => '001_create_categories',
        1 => '002_create_articles',
        2 => '003_create_article_categories',
        3 => '004_create_comments',
        4 => '005_create_likes',
        5 => '006_create_default_roles',
        6 => '007_add_salt_to_users',
        7 => '008_add_image_to_articles',
      ),
    ),
    'module' => array(    
    ),
    'package' => array(    
      'auth' => array(      
        0 => '001_auth_create_usertables',
        1 => '002_auth_create_grouptables',
        2 => '003_auth_create_roletables',
        3 => '004_auth_create_permissiontables',
        4 => '005_auth_create_authdefaults',
      ),
    ),
  ),
  'folder' => 'migrations/',
  'table' => 'migration',
  'flush_cache' => false,
  'flag' => NULL,
);
