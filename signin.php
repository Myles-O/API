<?php
// include the class file
require 'ClassAutoLoad.php';

// call the methods
$layouts->heading($conf);
$forms->login();
$layouts->footer($conf);
$ObjLayouts->header($conf);
$ObjLayouts->navbar($conf);
$ObjLayouts->banner($conf);
$ObjLayouts->form_content($conf, $ObjForms);
$ObjLayouts->footer($conf);