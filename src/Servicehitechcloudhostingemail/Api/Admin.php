<?php

declare(strict_types=1);

namespace Box\Mod\Servicehitechcloudhostingemail\Api;

require_once dirname(__DIR__) . '/vendor/autoload.php';

/** Admin API: admin/servicehitechcloudhostingemail/<method>. */
class Admin extends \FOSSBilling\Api\AbstractApi
{
    use \HiTechCloud\FOSSBilling\AdminApiTrait;

    protected const MODULE_ID = 'servicehitechcloudhostingemail';
}
