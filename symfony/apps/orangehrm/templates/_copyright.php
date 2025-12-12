<?php 
$rootPath = realpath(dirname(__FILE__)."/../../../../");

if (@include_once $rootPath."/lib/confs/sysConf.php") {
    $conf = new sysConf();
    // $version = $conf->getVersion();
}
$prodName = 'WS-HRPORTAL';
$copyrightYear = date('Y');

?>
<?php echo $prodName . ' ' . $version;?><br/>
&copy;<?php echo $copyrightYear;?> <a href="http://www.woodenstreet.com" target="_blank">Woodenstreet, Pvt</a>. All rights reserved.
