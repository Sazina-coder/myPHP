<?php
class domain {
    protected static $info = "we are learning";
  protected static function getWebsiteName() {
    return "W3Schools.com";
  }
}

class domainW3 extends domain{
  public $websiteName;
  public function __construct() {
    $this->websiteName = parent::getWebsiteName();
    echo parent::$info;
  }


}

$domainW3 = new domainW3;
echo $domainW3 -> websiteName;
?>