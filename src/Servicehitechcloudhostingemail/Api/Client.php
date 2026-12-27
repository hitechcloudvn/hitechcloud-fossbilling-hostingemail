<?php

declare(strict_types=1);

namespace Box\Mod\Servicehitechcloudhostingemail\Api;

require_once dirname(__DIR__) . '/vendor/autoload.php';

/** Client API: client/servicehitechcloudhostingemail/<method>. */
class Client extends \FOSSBilling\Api\AbstractApi
{
    use \HiTechCloud\FOSSBilling\ClientApiTrait;
}
