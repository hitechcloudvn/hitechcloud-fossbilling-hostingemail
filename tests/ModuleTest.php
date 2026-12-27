<?php

declare(strict_types=1);

namespace HiTechCloud\FOSSBilling\Module\Tests;

use HiTechCloud\FOSSBilling\Testing\ModuleTestCase;

/** Shared lifecycle suite (mock HTTP) run against this module's generated Service class. */
final class ModuleTest extends ModuleTestCase
{
    protected function serviceClass(): string
    {
        return \Box\Mod\Servicehitechcloudhostingemail\Service::class;
    }

    public function testModuleFilesAreGenerated(): void
    {
        $dir = dirname(__DIR__) . '/src/Servicehitechcloudhostingemail';
        $manifest = json_decode((string) file_get_contents($dir . '/manifest.json'), true, 512, JSON_THROW_ON_ERROR);
        self::assertSame('servicehitechcloudhostingemail', $manifest['id']);
        foreach (['admin/mod_servicehitechcloudhostingemail_settings', 'admin/mod_servicehitechcloudhostingemail_config', 'admin/mod_servicehitechcloudhostingemail_manage', 'client/mod_servicehitechcloudhostingemail_manage'] as $tpl) {
            $content = (string) file_get_contents($dir . '/templates/' . $tpl . '.html.twig');
            self::assertStringNotContainsString('{{GROUP}}', $content);
            self::assertStringNotContainsString('{servicehitechcloudhostingemail}', $content);
        }
        self::assertSame('hostingemail', \Box\Mod\Servicehitechcloudhostingemail\Service::GROUP);
    }
}
