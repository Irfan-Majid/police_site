<?php

// This is the database connection configuration.
return array(
    //'connectionString' => 'sqlite:' . dirname(__FILE__) . '/../data/testdrive.db',
    // uncomment the following lines to use a MySQL database
    'connectionString' => 'mysql:host=localhost;dbname=chattogr_chattogram',
    'emulatePrepare' => true,
    'username' => 'chattogr_chattog',
    'password' => '*chattogram123',
    'charset' => 'utf8',
    'tablePrefix' => 'os_'
);
