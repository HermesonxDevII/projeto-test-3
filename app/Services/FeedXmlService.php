<?php

namespace App\Services;

use Laravelium\Sitemap\Model;

class FeedXmlService
{
    private static $xml = "";

    public static function init()
    {
      self::$xml .= "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
      self::$xml .= "<listings>\n";
      self::$xml .= "\t<title>" . config('app.url') . " Feed</title>\n";
      self::$xml .= "\t<link rel=\"self\" href=\"" . config('app.url') . "\"/>\n";
    }

    public static function add($propertyDatas)
    {
      self::$xml .= "\t<listing>\n";

      foreach ($propertyDatas as $param => $value) {
        if ($param === 'address') {

          self::formatAddress($param, $value);

        } elseif (is_array($value)) {

          foreach ($value as $arrayValue) {

            self::$xml .= "\t\t<{$param}>\n";

            foreach ($arrayValue as $subparam => $subvalue) {
              self::$xml .= "\t\t\t<{$subparam}>{$subvalue}</{$subparam}>\n";
            }

            self::$xml .= "\t\t</{$param}>\n";
          }

        } else {

          self::$xml .= "\t\t<{$param}>{$value}</{$param}>\n";

        }
      }

      self::$xml .= "\t</listing>\n";
    }

    private static function formatAddress($addressComponent, $addressValues)
    {
      self::$xml .= "\t\t<{$addressComponent} format=\"simple\">\n";

      foreach ($addressValues as $componentName => $componentValue) {
        self::$xml .= "\t\t\t<component name=\"{$componentName}\">{$componentValue}</component>\n";
      }

      self::$xml .= "\t\t</{$addressComponent}>\n";

    }

    public static function record($fileName = 'feed', $storageDirectory = 'public')
    {
      self::$xml .= "</listings>";

      $fp = fopen("{$storageDirectory}/{$fileName}.xml", "w+");
      fwrite($fp, self::$xml);
      fclose($fp);
    }
}